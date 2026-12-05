<?php
namespace tlc\tts;

if(!defined('APP_DIR')) { http_response_code(405); error_log("Invalid entry attempt: ".__FILE__); die(); }

require_once(app_file('admin/modal_alert.php'));

log_mark("-------------- Start of Preview --------------");

validate_and_retain_nonce('preview');

require_once(app_file('shared/cookiejar.php'));
require_once(app_file('shared/survey_content.php'));
require_once(app_file('survey/elements.php'));
require_once(app_file('shared/elements.php'));
require_once(app_file('survey/render.php'));

$page_title = 'Survey Preview';

$survey_title = $_POST['title'] ?? '[No Name]';
$content      = SurveyContent::fromJsonString($_POST['content']??''); 
$preview_js   = filter_var($_POST['preview_js'] ?? false, FILTER_VALIDATE_BOOLEAN);

$userid = active_userid();

start_preview_page($survey_title,$userid,$preview_js);
add_modal_alert();

render_survey('preview',$content);

$user_menu = js_uri('user_menu','survey');

$nonce = gen_nonce('preview-lock');
echo "<script>const lock_nonce='$nonce';</script>";
add_admin_lock();

echo "<script>const ttt_preview = true;</script>";
echo "<script type='module' src='",js_uri('preview','survey'),"'></script>";
echo "<script type='module' src='$user_menu'></script>";

end_page();
die();