<?php
namespace tlc\tts;

if(!defined('APP_DIR')) { http_response_code(405); error_log("Invalid entry attempt: ".__FILE__); die(); }

require_once(app_file('shared/elements.php'));
require_once(app_file('shared/utils/timestamps.php'));

/**
 * Adds the header for the survey page
 * 
 * - Note that the provided submitted/draft times are unix timestamps.
 * 
 *  @param array{
 *   title: string,
 *   submitted?: int,
 *   draft?: int,
 * } $kwargs 
 * @return void 
 */
function start_survey_page(array $kwargs)
{
  start_header($kwargs['title']);
  add_tab_name('ttt_survey');

  add_js_resources('survey');
  add_css_resources('survey');

  end_header();

  add_navbar(
    kwargs:$kwargs,
    callbacks:[
      'add_navbar_center' => function(array $kwargs) : void { 
        add_navbar_center_survey($kwargs); 
      },
      'add_navbar_right' => function(array $kwargs) : void {
        $userid = $kwargs['userid'] ?? null;
        if($userid) { add_user_menu($userid); }
      },
    ],
    include_nojs_user_menu: true,
  );

  add_js_recommended();
  add_status_bar();

  start_body();
}

/**
 * Adds the HTML for the center of the navbar for surveys
 * 
 * - Note that the provided submitted/draft times are unix timestamps.
 * 
 * @param array{
 *   submitted?: int,
 *   draft?: int,
 */
function add_navbar_center_survey(array $kwargs) : void
{
  $submitted = $kwargs['submitted'] ?? null;
  $draft     = $kwargs['draft']     ?? null;

  if($submitted && $draft) {
    $ts1 = recent_timestamp_string($submitted);
    $ts2 = recent_timestamp_string($draft);
    echo "<div class='survey-status'>";
    echo "<div class='key'>Last Submitted</div><div class='timestamp'>$ts1</div>";
    echo "<div class='key'>Last Saved Draft</div><div class='timestamp'>$ts2</div>";
    echo "</div>";
  }
  elseif($draft) { 
    $ts = recent_timestamp_string($draft);
    echo "<div class='survey-status'>";
    echo "<div class='key'>Submitted</div><div class='timestamp'></div>";
    echo "<div class='key'>Last Saved Draft</div><div class='timestamp'>$ts</div>";
    echo "</div>";
  }
  elseif($submitted) {
   if($kwargs['reopen'] ?? false) {
     $ts = recent_timestamp_string($submitted);
     echo "<div class='survey-status'>";
     echo "<div class='key'>Last Submitted</div><div class='timestamp'>$ts</div>";
     echo "</div>";
   }
  }
  else {
    echo "<b>Welcome</b>";
  }
}

/**
 * Adds the header for the preview page
 * @param string $title 
 * @param string $userid 
 * @param bool $enable_js 
 * @return void 
 */
function start_preview_page(string $title,string $userid,bool $enable_js=true)
{
  start_header($title);
  add_tab_name('ttt_preview');

  // We want to load the survey css and javascript
  if($enable_js) { 
    add_js_resources('survey');
  }
  add_css_resources(
    'survey',
    css_uri('modal_alert','admin'),
  );

  end_header();

  // But, we want the navbar to reflect that this is preview context
  add_navbar(
    kwargs: ['userid'=>$userid, 'title'=>$title],
  );

  add_js_recommended($enable_js ? 'noscript' : 'div');
  add_status_bar();

  start_body();
}

/**
 * Adds the HTML for the center of the navbar for preview pages
 * @return void 
 */
function add_navbar_center_preview() {
  echo '<b>Preview</b>';
}

/**
 * Adds the header for a survey page when there is no active survey
 * @return void 
 */
function start_nosurvey_page()
{
  $context = 'survey';

  start_header();
  add_tab_name("ttt_$context");

  add_js_resources($context);
  add_css_resources($context);

  end_header();

  $userid = active_userid() ?? null;

  add_navbar(
    kwargs:['userid'=>$userid],
    callbacks:[
      'add_navbar_center' => function() : void {},
      'add_navbar_right' => function(array $kwargs) : void {
        $userid = $kwargs['userid'] ?? null;
        if($userid) { add_user_menu($userid); }
      },
    ],
  );

  add_js_recommended();

  start_body();
}

/**
 * Looks up the user draft/submitted status and returns this as a colon delineated string
 * @param string $userid 
 * @param string $survey_id 
 * @return string 'draft:submitted' timestamps
 */
function user_status_timestamps(string $userid,string $survey_id) : string
{
  $query = <<<MYSQL
    select UNIX_TIMESTAMP(draft),UNIX_TIMESTAMP(submitted)
      from tlc_srv_user_status 
     where userid=? and survey_id=?
  MYSQL;
  $row = MySQLFetchOneAssoc($query,'si',$userid,intval($survey_id));
  return $row ? implode(':',$row) : 'null:null';
}

/**
 * Compares the current status timestamps with the timestamps in the POST
 * @param string $current timestamp string as returned by user_status_timestamps
 * @return array{
 *    ?change: string what changed
 *    old_draft: ?int draft timestamp in $_POST
 *    old_submitted: ?int submitted timestamp in $_POST
 *    cur_draft: ?int draft timestamp currently in database
 *    cur_submitted: ?int submitted timestamp curreintly in database
 * }
 */
function compare_status_timestamps(string $current) : array
{
  $to_int = fn($s) => $s==='' ? null : intval($s);

  $cur  = explode(':', $current);
  $cur_draft     = $to_int($cur[0]);
  $cur_submitted = $to_int($cur[1]);

  $post = explode(':', $_POST['timestamps'] ?? 'null:null');
  $post_draft     = $to_int($post[0]);
  $post_submitted = $to_int($post[1]);

  if($cur_submitted !== $post_submitted) {
    $change = 'new survey responses were submitted'; 
  } elseif($cur_draft !== $post_draft) { 
    $change = 'a new draft was saved'; 
  } else {
    $change = null;
  }

  return [
    'modified'      => $change,
    'old_draft'     => $post_draft,
    'old_submitted' => $post_submitted,
    'cur_draft'     => $cur_draft,
    'cur_submitted' => $cur_submitted,
  ];
}
