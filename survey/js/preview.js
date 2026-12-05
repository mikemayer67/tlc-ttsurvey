import AdminLock from '../../admin/js/admin_lock.js';
import modal_alert from '../../admin/js/modal_alert.js';

/**
 * Controller for the admin lock when showing the preview page
 *   See also admin.js for the admin lock controller for admin pages
 */

let _admin_lock = AdminLock(
  admin_lock, 'preview-lock', lock_nonce, 
  {
    lostLock: function(locked_by) {
      modal_alert({
          line_one:"You have lost your lock on the Admin Dashboard to " + locked_by + ".",
          line_two:"The current preview may no longer reflect the newest survey layout."
      })
    },
    lockKeyChanged: function() { 
      modal_alert({
        line_one:"While you were away, someone else obtained and released a lock on the Admin Dashboard.",
        line_two:"You may want to reloaded the page to pick up any changes they may have made."
      })
    },
    lockExpiring: function() { 
      modal_alert({
        line_one:"You are about to lose your lock on the Admin Dashboard due to inactivity.",
        line_two:"Hit OK to try to retain it",
        on_complete: () => { _admin_lock.jiggle(); }
      });
    },
  }
);
