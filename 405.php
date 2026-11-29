<?php
namespace tlc\tts;

if(!defined('APP_DIR')) {define('APP_DIR', dirname(__file__));}

require_once(APP_DIR.'/core/init.php');
require_once(app_file('core/elements.php'));
require_once(app_file('core/logger.php'));

define('RENDERING_ERR_PHP',true);

$url = dirname($_SERVER['SCRIPT_NAME']);

start_fault_page('405');

echo "<div class='ttt-splash'>";
echo "<a href='".app_uri()."' target='ttt_survey'>";
$tmp = img_tag('405.png','','Click here to return to the survey');
echo $tmp;
echo "</a>";

echo "</div>";

end_page();
