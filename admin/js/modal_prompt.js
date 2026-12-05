/**
 * @typedef {Function} ModalPromptCallback
 * @param {Event} event
 * @returns {void}
 */

/**
 * @typedef {Object} ModalPromptOptions
 * @property {string} [context='prompt']
 * @property {string} line_one
 * @property {string} [line_two]
 * @property {string} [ok_text='OK']
 * @property {string} [cancel_text='Cancel']
 * @property {ModalPromptCallback} [on_ok=null]
 * @property {ModalPromptCallback} [on_cancel=null]
 */
/**
 * Presents the modal alert dialog box and return which button was pressed
 * @param {ModalPromptOptions} kwargs 
 * @returns {Promise<'ok'|'cancel'>}
 */
export default async function modal_prompt(kwargs)
{
  kwargs = {
    context:'prompt',
    line_two:"",
    ok_text:"OK",
    cancel_text:"Cancel",
    on_ok:null,
    on_cancel:null,
    ...kwargs
  };

  const $dialog = $('#modal-' + kwargs.context);
  const  dialog = $dialog[0];

  if(dialog.open) {
    alert("Internal Error: Attempting to open two modal prompt dialog boxes at once");
    return 'cancel';
  }

  $dialog.addClass('has-cancel');
  $dialog.find('.line.one').html(kwargs.line_one).show();
  $dialog.find('.line.two').html(kwargs.line_two).toggle(kwargs.line_two.length>0);
  $dialog.find('.ok').html(kwargs.ok_text);
  $dialog.find('.cancel').html(kwargs.cancel_text).show();

  $dialog.off('close');
  const response = new Promise(resolve => {
    $dialog.one('close', (e) => { 
      const response = dialog.returnValue;
      if(kwargs.on_ok     && response === 'ok'    ) { kwargs.on_ok(e);     }
      if(kwargs.on_cancel && response === 'cancel') { kwargs.on_cancel(e); }
      resolve(dialog.returnValue) 
    });
  });
  
  dialog.showModal();

  return await response;
}