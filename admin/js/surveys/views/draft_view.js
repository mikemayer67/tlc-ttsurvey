import {hide_status, show_status} from '../../admin.js'
import {preview_handler} from './preview_handler.js';

export default function init(ce)
{
  const _info_edit    = $('#info-edit');
  const _survey_name  = $('#survey-name');

  async function block_survey_select()
  {
    if( !is_dirty() ) { return false; }

    const $dialog = $('#modal-alert');

    $dialog.addClass('has-cancel');
    $dialog.find('.line').hide();
    $dialog.find('.line.one').show().html('You have unsaved changes');
    $dialog.find('.line.two').show().html('If you switch surveys you, you will lose your changes');
    $dialog.find('.ok').html('Switch Survey');
    $dialog.find('.cancel').html('Stay Here');

    const response = new Promise(resolve => {
      $dialog.one('close', () => {
        resolve( $dialog.prop('returnValue') === 'cancel')
      });
    });

    $dialog[0].showModal();
    const result = await response;
    return result;
  }

  function select_survey()
  {
    ce.metadata.update_for_survey();

    _survey_name.attr({ required:false, placeholder:ce.cur_survey.title}).val('');

    ce.form.find('input.watch').on('input',ce.handle_input).on('change',ce.handle_change);
    ce.form.find('select.watch').on('change',ce.handle_change);

    ce.submit.val('Save Changes').prop('disabled',true);
    ce.revert.val('Revert').prop('disabled',true).css('opacity',0);
    ce.submit.show();
    ce.revert.show();
    ce.preview_js.val("Preview Survey");
    ce.preview.show();
    ce.download_pdf.show();

    // change the ContentDataLoaded handler
    $(document)
    .off('ContentDataLoaded')
    .on('ContentDataLoaded', function(e,id,data) { 
      ce.controller.update_content(data);
      validate_all();
    } );

    // note that if the content associated with the current survey has not yet been
    //   retrieved from the server, the returned content value will be null and an
    //   AJAX call will be issued to retrieve the data.  On completion of retrieving
    //   the data, a ContentDataLoaded event will be triggered.
    const content = ce.survey_data.content( ce.cur_survey.id );

    ce.controller.enable_edits();
    ce.controller.update_content(content);
    _saved_name = _survey_name.val().trim();
    validate_all();
  }


  function update_info()
  {
    _info_edit.show();
  }

  // Input Validation
  
  function validate_input($sender,event)
  {
    hide_status();
    validate_all();
  }

  function validate_all()
  {
    ce.metadata.validate_survey_name();
    update_submit_revert();
  }

  function update_submit_revert()
  {
    const dirty = is_dirty();

    const can_submit = (
      dirty &&
      ( ce.form.find('.invalid-value').length === 0) &&
      ( ce.controller.can_submit() )
    );

    ce.preview.prop('disabled',!has_content());

    if(dirty) { 
      ce.revert.prop('disabled',false).css('opacity',1); 
      ce.controls?.disable_action_links();
    } 
    else      
    { 
      ce.revert.prop('disabled',true).css('opacity',0); 
      ce.controls?.enable_action_links();
    }

    ce.submit.prop('disabled', can_submit === false);
  }

  $(document).on('SurveyWasReordered',update_submit_revert);
  $(document).on('SurveyWasModified',update_submit_revert);

  function is_dirty()
  {
    const cur_name = _survey_name.val().trim();
    if( cur_name !== _saved_name )   { return true; }
    if( ce.undo_manager?.hasUndo() ) { return true; }
    return false;
  }

  function has_content()
  {
    const content = ce.controller.content();
    if(!content)          { return false; }
    if(!content.sections) { return false; }
    return Object.keys(content.sections).length > 0;
  }

  function handle_revert()
  {
    _survey_name.val(_saved_name);
    
    const content = ce.survey_data.content( ce.cur_survey.id );
    ce.controller.update_content(content);

    $(document).trigger('SurveyDataChanged');
    validate_all();
  }

  function handle_submit()
  {
    var survey_name = _survey_name.val().trim();
    if( survey_name.length == 0 ) { survey_name = ce.cur_survey.title; }

    const content = ce.controller.content();
    const json_content = JSON.stringify(content);

    var formData = new FormData();
    formData.append('nonce',ce.nonce);
    formData.append('ajax','admin/update_survey');
    formData.append('id',ce.cur_survey.id);
    formData.append('name',survey_name);
    formData.append('content',json_content);

    $.ajax( {
      type: 'POST',
      url: window.location.pathname,
      contentType: false,
      processData: false,
      dataType: 'json',
      data:formData,
    })
    .done( function(data,status,jqXHR) {
      if(data.success) {
        _saved_name = '';

        ce.cur_survey.title = survey_name;
        ce.survey_data.content(ce.cur_survey.id,data.content);
        _survey_name.val('');

        $(document).trigger('SurveyDataChanged');
        show_status('info','Changes Saved');

        select_survey();

      } else {
        // should never get here...
        ajax_internal_error(jqXHR);
      }
    } )
    .fail( function(jqXHR,textStatus,errorThrown) { 
      ajax_error_handler(jqXHR,'update survey');
    } )
    .always( function() {
      validate_all();
    });
  }

  function handle_preview(e)
  {
    preview_handler(ce,e);
  }


  var _saved_name = _survey_name.val().trim();

  return {
    state:'draft',
    block_survey_select, select_survey,
    update_info, is_dirty, validate_input,
    handle_revert, handle_submit, handle_preview,
  };
};
