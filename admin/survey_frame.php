<?php
namespace tlc\tts;

if(!defined('APP_DIR')) { http_response_code(405); error_log("Invalid entry attempt: ".__FILE__); die(); }

require_once(app_file('include/question/types.php'));

echo "<script>\n const typeLabels = " . json_encode(QuestionType::labels()) . ";\n</script>\n";

$hints = [
  'section' => [
    'name' => ( 
      'Name used to identify this section.  If Collapsible is YES, the section name will be included in the '.
      'survey. Otherwise, it will only be used in the Admin Dashboard'),
    'collapsible' => ( 
      'Whether or not this section will be able to be collapsed (temporarily hidden) in the survey. '.
      ' Note that if the section is not collapsible, the section name will not be displayed.'),
    'intro' => ( 
      '<b>This field is optional.</b>  If provided, it will be displayed in the survey before '.
      'any of the questions or info text within this section.  The text can be stylized using markdown. '.
      "p><a href='https://www.markdownguide.org/basic-syntax' target='_blank'>Markdown Reference</a></p>"),
  ],
  'group' => [
    'name' => ( 
      'Name used to identify this group. It will only be used in the Admin Dashboard'),
  ],
  'question' => [
    'archive' => (
      'Adds an existing question into the survey.  This option should be used whenever possible as it '.
      'maintains continuity between this survey and the survey(s) from which it was cloned.'
    ),
    'type' => (
       'Type of "question" entry in the survey. Possible values are: '.
       '<p><b>'.QuestionType::Info->label().'</b> - Not actually a question.  This is a block of information included in the survey.</p>'.
       '<p><b>'.QuestionType::Bool->label().'</b> - For use with Yes/No questions.</p>'.
       '<p><b>'.QuestionType::SelectOne->label().'</b> - Participant can select no more than one option</p>'.
       '<p><b>'.QuestionType::SelectMulti->label().'</b> - Participant can select as many options as apply</p>'.
       '<p><b>'.QuestionType::FreeText->label().'</b> - A text box is provided for participant to provide a response in their own words.</p>'),
    'infotag' => (
      '<b>This field is optional.</b> If provided, it will be shown in the structure layout tree (&larr;) '.
      'rather than a truncated version of the information text.'.
      '<p>This label will not appear anywhere in the survey itself. It is for use in the Admin Dashboard only</p>'),
    'wording' => 'The actual wording of the question on the survey',
    'layout' => 'This field dictates how provided responses are displayed.',
    'intro' => (
      '<b>This field is optional.</b>  If provided, this will appear in the survey prior to the quesiton. '.
      'It can be used to provide additional information (background, context, whatever...) about the question. '.
      'The text can be stylized using markdown. '.
      "<p><a href='https://www.markdownguide.org/basic-syntax' target='_blank'>Markdown Reference</a></p>" ),
    'options' => (
      'For multiple choice questions, this is the list of options available to choose from. '.
      'There must be at least one option provided for the question to be valid.  Ideally, there '.
      'will be more than one option.  Otherwise, consider using a Simple Checkbox question.'.
      '<p class="editor-only"><b>Click</b> in the box above to reveal/hide the lists of available options</p>'.
      '<p class="editor-only"><b>Drag/Drop</b> options to reorder how they will be displayed in the survey.</p>'.
      '<p class="editor-only"><b>Click</b> on the <b>x</b> next any given option to remove it from the list</p>'.
      'Background'.
      '<p style="pad-top:3px;"><b>White</b>: question specfic option</p>'.
      '<p style="pad-top:3px;"><b>Gray</b>: general use option</p>'
    ),
    'other' => (
      '<b>This field is optional.</b> If the checkbox is selected, the survey will provide the participant ' .
      'a field to enter their own response to a multiple choice question.  This field will be labeled as ' .
      '"Other" unless a different label is provided here.'),
    'qualifier' => (
      '<b>This field is optional.</b>  This is used when it would be useful to allow the participant '.
      'to provide additional information about their response.  If specified, this field provides '.
      'the prompt that will appear in the survey to introduce the input field used to '.
      'qualify their response.'),
    'info' => (
      'The text of the information block.  The text can be stylized using markdown.'.
      "<p><a href='https://www.markdownguide.org/basic-syntax' target='_blank'>Markdown Reference</a></p>"),
    'popup' => (
      '<b>This field is optional.</b>  If provided, it provides the text that '.
      'will appear in the popup hint associated with the question input fields. '.
      'This text can be stylized uing markdown. '.
      "<p><a href='https://www.markdownguide.org/basic-syntax' target='_blank'>Markdown Reference</a></p>"),
  ],
];

$labels = [
  'section' => [
    'name'        => 'Name',
    'collapsible' => 'Collapsible',
    'intro'       => 'Intro',
  ],
  'group' => [
    'name'        => 'Name',
  ],
  'question' => [
    'archive'     => 'Archive',
    'type'        => 'Type',
    'infotag'     => 'Info Tag',
    'wording'     => 'Wording',
    'layout'      => 'Layout',
    'intro'       => 'Intro',
    'options'     => 'Options',
    'other'       => 'Other',
    'qualifier'   => 'Qualifier',
    'info'        => 'Info',
    'popup'       => 'Popup Info',
  ],
];

function add_viewer_entry($scope, $key) 
{
  global $hints;
  global $labels;

  $label = $labels[$scope][$key];
  $hint = $hints[$scope][$key];
  $hint_id = "$scope-$key-hint";
  echo "<div class='$key label' data-hint='$hint_id'><span>$label:</span></div>";
  echo "<div class='$key value'>";
  echo "  <div class='text'></div>";
  echo "  <div id='$hint_id' class='hint'>$hint</div>";
  echo "</div>";
}

function add_editor_input($scope, $key, $kwargs=[])
{
  global $hints;
  global $labels;

  $label = $labels[$scope][$key];
  $hint = $hints[$scope][$key];
  $extra = $kwargs['extra_classes'] ?? '';
  $required = $kwargs['required'] ?? false;
  $placeholder = $required ? '[required]' : '[optional]';
  $name = "$scope-$key";
  $hint_id = "$scope-$key-hint";

  $attributes = "name='$name' data-key='$key' placeholder='$placeholder'";

  $maxlen = $kwargs['maxlen'] ?? 0;
  if($maxlen) { $attributes .= " maxlength='$maxlen'"; }

  echo "<div class='$key $extra label' data-hint='$hint_id'><span>$label:</span></div>";
  echo "<div class='$key $extra value'>";
  echo "  <div class='wrapper'>";
  echo "    <input class='$scope $key' $attributes></input>";
  echo "    <span class='error'></span>";
  echo "  </div>";
  echo "  <div id='$hint_id' class='hint'>$hint</div>";
  echo "</div>";
}

function add_editor_textarea($scope, $key, $kwargs=[])
{
  global $hints;
  global $labels;

  $label = $labels[$scope][$key];
  $hint = $hints[$scope][$key];

  $extra    = $kwargs['extra_classes'] ?? '';
  $required = $kwargs['required'] ?? false;
  $maxlen   = $kwargs['maxlen'] ?? 1024;

  $placeholder = $required ? '[required]' : '[optional]';
  $name = "$scope-$key";
  $hint_id = "$scope-$key-hint";

  $class = "$scope $key";
  $attr = "name='$name' data-key='$key' placeholder='$placeholder' maxlength='$maxlen'";

  if($kwargs['autoresize'] ?? false) {
    $attr  .= " rows='1'";
    $class .= " auto-resize";
  }

  echo "<div class='$key $extra label' data-hint='$hint_id'><span>$label:</span></div>";
  echo "<div class='$key $extra value'>";
  echo "  <div class='textarea-wrapper'>";
  echo "    <textarea class='$class' $attr></textarea>";
  echo "    <div class='char-count'><span class='cur'>0</span>/<span class='max'>$maxlen</span></div>";
  echo "    <span class='error'></span>";
  echo "  </div>";
  echo "  <div id='$hint_id' class='hint'>$hint</div>";
  echo "</div>";
}

function add_editor_select($scope, $key, $options, $kwargs=[])
{
  global $hints;
  global $labels;

  $label = $labels[$scope][$key];
  $hint = $hints[$scope][$key];

  $extra = $kwargs['extra_classes'] ?? '';
  $type  = $kwargs['type'] ?? 'default';

  $name = "$scope-$key";
  $hint_id = "$scope-$key-hint";

  $data = "data-key='$key' data-type='$type'";

  echo "<div class='$key $extra label' data-hint='$hint_id'><span>$label:</span></div>";
  echo "<div class='$key $extra value'>";
  echo "  <select class='$scope $key' name='$name' $data>";
  foreach($options as [$value,$label]) {
    echo "    <option value=$value>$label</option>";
  }
  echo "  </select>";
  echo "  <div id='$hint_id' class='hint'>$hint</div>";
  echo "</div>";
}

function add_archive_select()
{
  global $hints;
  global $labels;

  $label = $labels['question']['archive'];
  $hint  = $hints['question']['archive'];

  $hint_id = 'archive-select-hint';

  echo "<div class='archive label' data-hint='$hint_id'><span>$label:</span></div>";
  echo "<div class='archive value'>";
  echo "  <select class='question archive' name='question-archive' data-key='archive'>";
  echo "    <option value=''>Select Question...</option>";
  echo "  </select>";
  echo "  <div id='$hint_id' class='hint'>$hint</div>";
  echo "</div>";
}

function add_type_select()
{
  global $hints;
  global $labels;
  global $type_labels;

  $label = $labels['question']['type'];
  $hint  = $hints['question']['type'];

  $hint_id = 'type-select-hint';

  echo "<div class='type label' data-hint='$hint_id'><span>$label:</span></div>";
  echo "<div class='type value'>";
  echo "  <div class='type-wrapper'>";
  echo "    <div class='text'></div>";
  echo "    <select class='question type' name='question-type' data-key='type'>";
  echo "      <option value=''>Required...</option>";
  foreach(QuestionType::labels() as $key => $value) {
    echo "    <option value='$key'>$value</option>";
  }
  echo "    </select>";
  echo "  </div>";
  echo "  <div id='$hint_id' class='hint'>$hint</div>";
  echo "</div>";
}

function add_options_entry($kwargs=[])
{
  global $hints;
  global $labels;

  $label = $labels['question']['options'];
  $hint  = $hints['question']['options'];

  $hint_id = 'options-entry-hint';

  echo "<div class='options label' data-hint='$hint_id'><span>$label:</span></div>";

  echo "<div class='options value'>";
  echo "  <div class='selected'></div>";
  echo "  <span class='error'></span>";
  echo "  <div id='$hint_id' class='hint'>$hint</div>";
  echo "  <div id='option-entry-buttons'>";
  echo "    <button id='add-new-option'>Create New Option</button>";
  echo "    <label class='toggle-pool'>";
  echo "      <input type='checkbox' class='toggle-pool'>";
  echo "      <span class='show'>Show</span><span class='hide'>Hide</span>";
  echo "      Available Options";
  echo "    </label>";
  echo "  </div>";
  echo "  <div class='pool'></div>";
  echo "</div>";
}

function add_option_editor($kwargs=[])
{
  echo "<dialog id='option-editor' class='modal'>";
  echo "  <form method='dialog'>";
  echo "    <div class='prompt'></div>";
  echo "    <div class='label'>Wording</div>";
  echo "    <input id='option-text' type='text' placeholder='how option will appear on the survey'></label>";
  echo "    <div class='wordcount'>xxx/yyy</div>";
  echo "    <div class='label'>Scope</div>";
  echo "    <div class='locked scope'></div>";
  echo "    <div class='radio scope'>";
  echo "      <label class='radio'>";
  echo "        <input type='radio' id='option-is-common' name='scope' value='common'>";
  echo "        Common use <i>(available to multiple questions)</i>";
  echo "      </label></div>";
  echo "    <div class='radio scope'>";
  echo "      <label class='radio'>";
  echo "        <input type='radio' id='option-is-specific' name='scope' value='specific'>";
  echo "        Question specific (intended for this question only)";
  echo "      </label></div>";
  echo "    <div class='submit-bar'>";
  echo "      <button type='submit' id='option-ok' value='ok'>OK</button>";
  echo "      <button type='submit' id='option-cancel' value='cancel' formnovalidate>Cancel</button>";
  echo "    </div>";
  echo "  </form>";

  echo "</dialog>";
}

function add_other_input($wargs=[])
{
  global $labels;
  global $hints;

  $label = $labels['question']['other'];
  $hint  = $hints['question']['other'];

  $hint_id = 'other-input-hint';

  echo "<div class='other label' data-hint='$hint_id'><span>$label:</span></div>";
  echo "<div class='other has_other value'>";
  echo "  <div class='wrapper'>";
  echo "    <input class='question has_other' type='checkbox' data-key='has_other'>";
  echo "    <input class='question other' type='text' data-key='other' placeholder='Other' maxlength=25>";
  echo "    <span class='error'></span>";
  echo "  </div>";
  echo "  <div id='$hint_id' class='hint'>$hint</div>";
  echo "</div>";
}

// 
// Start of the actual html generation
//

echo "<div id='editor-frame'>";
echo "  <div class='content-header'></div>";
echo "  <div class='hint-hint'>Click or hover on any of the entry labels for more info about that entry.</div>";

// maxlen values for name and intro
// must not exceed the varchar size in tlc_srv_sections
echo "<!--Section Editor-->";
echo "<div class='grid section editor'>";
add_editor_input('section','name',['required'=>true, 'maxlen'=>128]);
add_editor_textarea('section','intro',['maxlen'=>512]);
add_editor_select('section','collapsible',[[1,"YES"],[0,"NO"]], ['type'=>'int']);
echo "</div>";

echo "<!--Section Viewer-->";
echo "<div class='grid section viewer'>";
add_viewer_entry('section','name');
add_viewer_entry('section','intro');
add_viewer_entry('section','collapsible');
echo "  </div>";


// maxlen values for name
// must not exceed the varchar size in tlc_srv_groups
echo "<!--Group Editor-->";
echo "<div class='grid group editor'>";
add_editor_input('group','name',['required'=>true, 'maxlen'=>128]);
echo "</div>";

echo "<!--Group Viewer-->";
echo "<div class='grid group viewer'>";
add_viewer_entry('section','name');
echo "  </div>";


// maxlen values for wording/infotag, intro, other qualifier, and info 
// must not exceed the varchar size in tlc_srv_questions
echo "  <!--Question Editor-->";
echo "  <div class='grid question editor'>";
add_type_select();
echo "<div class='archive or'><span>or</span></div>";
echo "<div class='archive'><span></span></div>";
add_archive_select();
add_editor_input('question','infotag',['maxlen'=>128]);
add_editor_input('question','wording',['required'=>true, 'maxlen'=>128]);
add_editor_textarea('question','intro',['maxlen'=>'512']);
add_editor_select('question','layout',[]);
add_options_entry();
add_other_input(['maxlen'=>45]);
add_editor_input('question','qualifier',['maxlen'=>45]);
add_editor_textarea('question','popup',['maxlen'=>128, 'autoresize'=>true]);
add_editor_textarea('question','info',['required'=>true,'maxlen'=>1024]);
echo "  </div>";


echo "  <!--Question Viewer-->";
echo "  <div class='grid question viewer'>";
add_viewer_entry('question','type');
add_viewer_entry('question','wording');
add_viewer_entry('question','intro');
add_viewer_entry('question','layout');
add_viewer_entry('question','options');
add_viewer_entry('question','other');
add_viewer_entry('question','qualifier');
add_viewer_entry('question','popup');
add_viewer_entry('question','info');
echo "</div>";

echo "</div>";

