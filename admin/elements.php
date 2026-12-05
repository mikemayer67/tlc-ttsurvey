<?php
namespace tlc\tts;

if(!defined('APP_DIR')) { http_response_code(405); error_log("Invalid entry attempt: ".__FILE__); die(); }

require_once(app_file('shared/elements.php'));
require_once(app_file('shared/imagelib.php'));


function start_admin_page($cur_tab='login')
{
  add_tab_name('ttt_admin');
  start_header();

  echo "<script>let _cur_tab = " . json_encode($cur_tab ?? "") . ";</script>";
  add_js_resources();

  $css_uris = [
    css_uri('modal_alert','admin'),
  ];
  if(file_exists(app_file("css/$cur_tab.css"))) {
    $css_uris[] = css_uri($cur_tab);
  }
  if(file_exists(app_file("admin/css/$cur_tab.css"))) {
    $css_uris[] = css_uri($cur_tab,'admin');
  }
  $css_dir = app_file("admin/css/$cur_tab");
  foreach(glob("$css_dir/*.css") as $css_file) {
    $css_file = basename($css_file,'.css');
    $css_uris[] = css_uri("$cur_tab/$css_file",'admin');
  }
  add_css_resources('admin',...$css_uris);

  end_header();

  add_navbar(
    callbacks : [
      'add_navbar_right' => function(array $kwargs) : void {
        add_return_to_survey(); 
      },
    ]
  );

  add_js_required();
  add_admin_lock();
  add_small_screen_warning();
  add_status_bar();

  start_body();
}

function add_input_section($label,$fields)
{
  echo "<tr class='section-header'><td colspan='2'>$label</td></tr>";
  foreach($fields as $field) {
    add_input_field($field);
  }
}

function add_input_field($field)
{
  $key      = $field[0];
  $type     = $field['type'] ?? 'text';
  $min      = $field['min'] ?? null;
  $max      = $field['max'] ?? null;
  $step     = $field['step'] ?? null;
  $options  = $field['options'] ?? null;
  $info     = $field['info'] ?? null;
  $optional = $field['optional'] ?? false;
  $locked   = key_exists('value',$field);

  $cur_value = $field['value'] ?? Settings::raw($key) ?? '';
  $default   = $field['default'] ?? Settings::default($key) ?? '';

  echo "<tr class='$key'>";
  echo "<td class='label'>$key</td>";
  echo "<td class='input'>";
  if($options) {
    if(strlen($default) && strlen($cur_value)==0) { $cur_value = $default; }
    echo "<select id='{$key}_select' name='$key'>";
    foreach ($options as $index=>$option) {
      echo "<option value='$index'";
      if(strlen($cur_value) && $cur_value == $index) { 
        echo " selected='selected'";
      } 
      echo ">$option</option>";
    }
    echo "</select>";
  } 
  elseif ($type === 'image' ) {
    $images = ImageLibrary::all_images();

    echo "<div class=input-box>";
    echo "<select id='{$key}_select' name='$key'>";
    echo "<option class='none' value=''>None</option>";
    foreach($images as $image) {
      $name = $image['name'];
      echo "<option value='$name'";
      if($name === $cur_value) { echo " selected='selected'"; }
      echo ">$name</option>";
    }
    echo "</select>";
    echo "<input type='file' id='{$key}_file' name='{$key}_file' accept='image/*'>";
    echo "<div class='error' name='$key'>error</div></div>";
    echo "</div>";
  }
  elseif ($type === 'button' ) {
    // note that actual functionality will be added with javascript
    $label = $field['label'] ?? $key;
    $key = strtolower(str_replace(' ','_',$key));
    echo "<button id='{$key}_button'>$label</button>";
    echo "<span id='{$key}_response' class='button-response'></span>";
  } 
  else {
    echo "<div class=input-box>";
    echo "<input id='{$key}_input' type='$type' name='$key'";
    if(!is_null($min))  { echo " min='$min'";   }
    if(!is_null($max))  { echo " max='$max'";   }
    if(!is_null($step)) { echo " step='$step'"; }
    if(strlen($default)) {
      if($locked) { echo " value='$default'"; }
      else        { echo " placeholder='$default'"; }
    }
    elseif($optional) {
      echo " placeholder='[optional]'";
    } else {
      echo " placeholder='[required]' required";
    }

    if(strlen($cur_value)) { echo " value='$cur_value'"; }
    if($locked)            { echo " disabled"; }

    echo ">";
    echo "<div class='error' name='$key'>error</div></div>";
  }
  echo "</td></tr>";
  if($info) {
    if(!is_array($info)) { $info = [$info]; }
    echo "<tr class='$key info'><td></td>";
    echo "<td class='$key info'>";
    foreach ($info as $line) {
      echo "<div>$line</div>";
    }
    echo "</tr>";
  }
}

function add_admin_select($key,$users,$current,$info=null)
{
  echo "<ul>";
  if($info) { add_admin_info_text($key,$info); }
  foreach($current as $userid) {
    $name = $users[$userid];
    echo "<li class='user' userid='$userid' role='$key'>";
    echo "<button class='remove' userid='$userid' from='$key'>-</button>";
    echo "<span class='name'>$name</span>";
    echo "</li>";
  }
  echo "<li class='new user' role='$key'>";
  echo "<button class='add' to='$key'>+</button>";
  echo "<select id='new-$key-select' name='$key'>";
  echo "<option value=''>Add...</option>";
  foreach($users as $userid=>$name) {
    if(!in_array($userid,$current)) {
      echo "<option value='$userid'>$name</option>";
    }
  }
  echo "</select></li></ul>";
}

function add_admin_info_text($key,$info)
{
  echo "<li class='info $key'>$info</li>";
}
