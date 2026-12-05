<?php
namespace tlc\tts;

if(!defined('APP_DIR')) { http_response_code(405); error_log("Invalid entry attempt: ".__FILE__); die(); }

/**
 * Adds a <dialog> to the current page.  The context will be used both to
 *   form the <dialog> id and will be added as a class to the <dialog>.
 * @param string $context (defaults to alert)
 * @return void 
 */
function add_modal_alert($context='alert')
{
  $img=img_uri("icons8/info.png");
  echo "<dialog id='modal-$context' class='modal $context'>";
  echo "  <form method='dialog'>";
  echo "    <div class='content'>";
  echo "      <img src='$img'>";
  echo "      <div class='text-box'>";
  echo "        <p class='line one'></p>";
  echo "        <p class='line two'></p>";
  echo "      </div>";
  echo "      <div class='buttons'>";
  echo "        <button type='submit' class='cancel' value='cancel'>Cancel</button>";
  echo "        <button type='submit' class='ok' value='ok'>OK</button>";
  echo "      </div>";
  echo "    </div>";
  echo "  </form>";
  echo "</dialog>";
}