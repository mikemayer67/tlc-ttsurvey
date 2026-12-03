<?php
namespace tlc\tts;

if(!defined('APP_DIR')) { http_response_code(405); error_log("Invalid entry attempt: ".__FILE__); die(); }

/**
 * Adds a <dialog> to the current page with id='modal-alert'
 *   You will want to also include admin/css/modal.css and admin/js/modal.js
 * @return void 
 */
function add_modal_alert()
{
  $img=img_uri("icons8/info.png");
  echo "<dialog id='modal-alert' class='modal'>";
  echo "  <form method='dialog'>";
  echo "    <div class='content'>";
  echo "      <img src='$img'>";
  echo "      <div class='text-box'>";
  echo "        <p class='line one'></p>";
  echo "        <p class='line two'></p>";
  echo "      </div>";
  echo "      <div class='buttons'>";
  echo "        <button type='submit' class='ok' value='ok'>OK</button>";
  echo "        <button type='submit' class='cancel' value='cancel'>Cancel</button>";
  echo "      </div>";
  echo "    </div>";
  echo "  </form>";
  echo "</dialog>";
}