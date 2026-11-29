<?php
namespace tlc\tts;

if(!defined('APP_DIR')) { http_response_code(405); error_log("Invalid entry attempt: ".__FILE__); die(); }

require_once(app_file('include/surveys.php'));
require_once(app_file('include/question/group.php'));

$nonce = gen_nonce('admin-surveys');

$active_roles ??= [];
$is_admin = in_array('admin',$active_roles);

// survey data
$all_surveys = all_surveys();

// add content data to the first survey that will be shown
$id = $_REQUEST['survey'] ?? null;
if($all_surveys) {
  $index = null;
  if(isset($id)) {
    foreach( $all_surveys as $i => $s ) {
      if($s['survey_id'] == $id) {
        $index = $i;
        break;
      }
    }
  }
  if(!isset($index)) {
    $index = 0;
    $id = $all_surveys[0]['survey_id'];
  }
  $content = SurveyContent::fromSurveyID($id);
  $all_surveys[$index]['content'] = $content->for_js();
}

if(! ($all_surveys || $is_admin) ) {
  echo "<div class='notice'><p>There are currently no surveys in the database.</p><p>New surveys must be added by one of the admins.</p></div>";
  exit(0);
}

echo "<script>";
echo "const ttt_all_surveys = " . json_encode($all_surveys) . ";";
echo "const ttt_is_admin = " . ($is_admin ? "true" : "false") . ";";
echo "const ttt_initial_survey_id = " . ($id ? $id : "null") . ";";
echo "</script>";

$form_uri = app_uri('admin');
echo "<form id='admin-surveys' method='post' action='$form_uri'>";
add_hidden_input('nonce',$nonce);
add_hidden_input('preview-nonce',gen_nonce('preview'));
add_hidden_submit('action','surveys');


echo <<<HTMLCTRLS
<div class='survey-controls'>
  <div class='survey-id'>
    <select id='survey-select' name='survey-id'></select>
  </div>
  <label>Status:<span class='survey-status'></span></label>
  <div class='survey-actions'>
HTMLCTRLS;

if($is_admin) {
  echo "<button type='button' class='action draft'          data-target='active'>Go Live</a>";
  echo "<button type='button' class='action active'         data-target='draft'>Edit</a>";
  echo "<button type='button' class='action active add-sep' data-target='closed'>Close</a>";
  echo "<button type='button' class='action closed'         data-target='active'>Reopen</a>";
}

echo <<<HTML
  </div>
</div>

<div class='content-box'>

<!--Info Bar-->
<div class='info-bar'>
  <label class='info-label created'>Created:<span class='date'>???</span></label>
  <label class='info-label opened'>Opened:<span class='date'>???</span></label>
  <label class='info-label closed'>Closed:<span class='date'>???</span></label>
</div>

<!--New Survey Table-->
<table id='info-edit' class='input-table left'>
  <tr class='survey-name'>
    <td class='label'>Survey Name:</td>
    <td class='input-box'>
      <input id='survey-name' type='input' class='alphanum-only watch' name='survey_name'>
      <div class='error' name='survey_name'>error</div>
    </td>
  </tr><tr class='clone-from'>
    <td class='label'>Clone From:</td>
    <td><select id='survey-clone-from'>
      <option class='none' status='none' value='none' selected>--None--</option>
    </select></td>
  </tr>
</table>

<!--Survey Content-->
<div id='content-editor'>

  <div class='menubar'>
    <button class='up' data-hint='Move selection up'><span class=icon></span></button>
    <button class='down' data-hint='Move selection down'><span class=icon></span></button>
    <button class='add section below' data-hint='Insert new section below'><span class=icon></span></button>
    <button class='add section above' data-hint='Insert new section above'><span class=icon></span></button>
    <button class='add question below' data-hint='Insert new question below'><span class=icon></span></button>
    <button class='add question above' data-hint='Insert new question above'><span class=icon></span></button>
    <button class='add question clone' data-hint='Duplicate question'><span class=icon></span></button>
    <button class='add group' data-hint='Start new grouping'><span class=icon></span></button>
    <button class='remove group' data-hint='Remove grouping'><span class=icon></span></button>
    <button class='delete' data-hint='Delete selection'><span class=icon></span></button>
    <button class='undo' data-hint='Undo edit'><span class=icon></span></button>
    <button class='redo' data-hint='Redo edit'><span class=icon></span></button>
  </div>
  
  <div class='body'>
    <div id='survey-tree'>
      <div class='content-header'>Structure</div>
      <div class='info'>Drag to Reorder</div>
      <ul class='sections'></ul>
    </div>
    <div class='resizer'></div>
HTML;

require(app_file('admin/survey_frame.php'));

echo <<<HTML
  </div>

</div>

<!--Button Bar-->
</div>
<div class='submit-bar'>
  <input id='changes-submit' class='submit'     type='submit' value='Save Changes'>
  <input id='changes-revert' class='revert'     type='submit' value='Revert' formnovalidate>
  <input id='download-pdf' class='download-pdf' type='submit' value='Download PDF'>
  <input id='survey-preview-nojs' class='preview nojs' type='submit' value='Preview (no Javascript)'>
  <input id='survey-preview-js' class='preview js' type='submit' value='Preview Survey'>
</div>

</form>
HTML;

add_option_editor();

echo "<script type='module' src='", js_uri('surveys','admin'), "'></script>";
echo "<script src='", js_uri('dayjs.min'), "'></script>";
