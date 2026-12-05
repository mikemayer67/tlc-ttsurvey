import AdminLock from './admin_lock.js';
import modal_alert from './modal_alert.js';
import modal_prompt from './modal_prompt.js';

/**
 * @typedef {Object} AdminInitArgs
 * @property {null|function(): boolean} [is_dirty_fn]
 */

let _initialized = false;

let $_admin_status;
let _status_timer;

let _admin_nonce;
let $_admin_navbar;
const $_admin_tabs = {};

let _is_dirty_fn;

let _admin_lock;

/**
 * Initializes the shared admin javascript functionality
 * @param {AdminInitArgs} [kwargs={}]
 */
export default function init(kwargs={})
{
  if(_initialized) { throw new Error('admin.js initialized more than once'); }

  _is_dirty_fn = kwargs.is_dirty_fn;

  $('#ttt-body').show();

  $_admin_status = $('#ttt-status');
  $_admin_navbar = $('#admin-tabs');

  _admin_nonce = $_admin_navbar.find('input[name=nonce]').val();

  $_admin_navbar.find('button').each(
    function() { $_admin_tabs[$(this).attr('value')] = $(this) }
  );

  $('.left-box *').on('click', handle_exit_admin);
  $('#admin-tabs a.admin.login').on('click',handle_admin_login);
  $('#admin-tabs a.admin.logout').on('click',handle_admin_logout);
  $('#admin-tabs a.user.logout').on('click',handle_user_logout);

  $_admin_navbar.on('submit',handle_tab_change);

  // Note tbat admin_lock is a global set up in pip via a <script> tag
  if( !admin_lock.has_lock ) {
    show_status(
      'warning',
      "<div>Admin Dashboard is locked by <span class='admin-lock name'>"
      + admin_lock.locked_by + "</span>.</div><div>"
      + "Unless they renew it, the lock will expire in <span class='admin-lock timeout'>?</span></div>"
    );
  }
  _admin_lock = AdminLock( admin_lock, 'admin', _admin_nonce,
    {
      'lockAvailable': handle_lock_available,
      'lockKeyChanged': handle_lock_key_changed,
      'lockExpiring': handle_expiring_lock,
      'lostLock': handle_lost_lock,
      'updateLockState': handle_lock_state_update,
    }
  );
  
  _initialized = true;
}

/**
 * Add this to the top of all exported functions (other than init) to 
 *   raise an Error if it is called prior to initialization
 * @param {string} function_name 
 */
function requires_initialization(function_name)
{
  if(!_initialized) {
    throw new Error('admin.'+function_name+' called before initialization of admin.js');
  }
}

async function handle_exit_admin()
{
  const is_dirty = _is_dirty_fn?.() ?? false;
  if(!is_dirty) { 
    window.open(window.location.pathname, 'ttt_survey'); 
    return;
  }

  const user_response = await modal_prompt({
    line_one: 'You have unsaved changes',
    line_two: 'If you exit the dashboard, you may lose your changes',
    ok_text: 'Exit Dashboard',
    cancel_text: 'Stay Here',
    on_ok: (e) => {
      window.open(window.location.pathname,'ttt_survey');
    }
  });
}

function handle_admin_login() 
{
  window.location.assign( window.location.pathname + '?admin=login' );
}

function handle_admin_logout() {
  $.ajax( {
    type:'POST',
    url: window.location.pathname,
    dataType:'json',
    data:{ 'ajax':'admin/logout_admin','nonce':_admin_nonce},
  })
  .done( function(data,status,jqXHR) {
    window.location.assign( window.location.pathname + '?admin' );
  })
  .fail( function(jqXHR,textStatus,errorThrown) {
    ajax_error_handler(jqXHR,'log out admin');
  });
}

function handle_user_logout() {
  $.ajax( {
    type:'POST',
    url: window.location.pathname,
    dataType:'json',
    data:{ 'ajax':'admin/logout_user','nonce':_admin_nonce},
  })
  .done( function(data,status,jqXHR) {
    window.location.assign( window.location.pathname + '?admin' );
  })
  .fail( function(jqXHR,textStatus,errorThrown) {
    ajax_error_handler(jqXHR,'log out user');
  });
}

async function handle_tab_change(event)
{
  // only need to provide special handling of a tab change if there are unsaved changes.
  if(!_is_dirty_fn?.()) { return; }

  // block the tab switch for now
  event.preventDefault();

  const new_tab = $(event.originalEvent.submitter).val();

  const user_response = await modal_prompt({
    line_one:'You have unsaved changes',
    line_two:'If you switch tabs, you will lose your changes',
    ok_text:'Switch Tab',
    cancel_text:'Stay Here',
  });

  if(user_response === 'ok') {
    const new_tab_url = new URL(window.location.href);
    new_tab_url.searchParams.set('tab', new_tab);

    window.location.replace(new_tab_url);
  }
}

function handle_lock_available() 
{
  const url = new URL(window.location.href);
  if(_cur_tab.length > 0) {
    url.searchParams.set('tab', _cur_tab);
  }
  modal_alert({
    line_one: 'Admin Dashboard lock has been released',
    line_two: 'You are free to start making edits',
    on_complete: () =>  { window.location.replace(url.toString()) },
  });
}

function handle_lock_key_changed()
{
  modal_alert({
    line_one:'While you were away, someone else obtained and released a lock on the Admin Dashboard.',
    line_two:'This page will be reloaded to pick up any changes they may have made.',
    on_complete: () => { window.location.reload() },
  });
}

function handle_expiring_lock()
{
  modal_alert({
    line_one: 'You are about to lose your lock on the Admin Dashboard due to inactivity.',
    line_two: 'Acknowledge to try to retain it',
    on_complete: () => {
      // responding to the alert is an action, so let the admin lock know
      _admin_lock.jiggle();
    },
  });
}

function handle_lost_lock(locked_by)
{
  const url = new URL(window.location.href);
  if(_cur_tab.length > 0) {
    url.searchParams.set('tab', _cur_tab);
  }
  modal_alert({
    line_one: 'While you were away, you lost your lock on the Admin Dashboard.',
    line_two: 'It was acquired by '+locked_by,
    on_complete: () => { window.location.replace(url.toString()) },
  });
}

function handle_lock_state_update(timeout, locked_by=null) 
{
  const min = Math.floor(timeout/60);
  const sec = timeout - 60*min;
  const mmss = min.toString() + ":" + sec.toString().padStart(2,'0');
  // .admin-lock elements created in admin init function above
  $('.admin-lock.timeout').html(mmss);
  if(locked_by) { $('.admin-lock.name').html(locked_by); }
}

/**
 * Hides the admin status
 */
export function hide_status()
{
  $_admin_status.removeClass().addClass('none');
  clearTimeout(_status_timer);
  _status_timer = setTimeout(() => {$_admin_status.html('')},750);
}

/**
 * Displays the admin status, setting its display level (color) and
 *   message.
 * @param {'error'|'warning'|'info"'} level 
 * @param {string} msg 
 */
export function show_status(level,msg)
{
  clearTimeout(_status_timer);
  _status_timer = null;
  $_admin_status.removeClass('none').addClass(level).html(msg);
}
