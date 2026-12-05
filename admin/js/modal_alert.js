/**
 * @typedef {Function} ModalAlertCallback
 * @param {Event} event
 * @returns {void}
 */

/**
 * @typedef {Object} ModalAlertOptions
 * @property {string} [context='alert']
 * @property {string} line_one
 * @property {string} [line_two]
 * @property {string} [ok_text='OK']
 * @property {ModalAlertCallback} [on_complete=null]
 */
/**
 * Presents the modal alert dialog box and invokes optional callback when closed.
 * @param {ModalAlertOptions} kwargs 
 * @returns {void}
 */
export default function modal_alert(kwargs)
{
  kwargs = {
    context:'alert',
    line_two:"",
    ok_text:"OK",
    on_complete:null,
    ...kwargs
  };

  const $dialog = $('#modal-' + kwargs.context);
  const  dialog = $dialog[0];

  $dialog.removeClass('has-cancel');
  $dialog.find('.line.one').html(kwargs.line_one).show();
  $dialog.find('.line.two').html(kwargs.line_two).toggle(kwargs.line_two.length>0);
  $dialog.find('.ok').html(kwargs.ok_text);
  $dialog.find('.cancel').hide();

  $dialog.off('close');
  if(kwargs.on_complete) {
    $dialog.one('close', (e) => { kwargs.on_complete(e); }) }

  if(!dialog.open) { dialog.showModal() }
}