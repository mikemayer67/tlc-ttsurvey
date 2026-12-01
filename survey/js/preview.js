import AdminLock from '../../admin/js/admin_lock.js';

/**
 * Controller for the a
 */

function preview_alert(line_one,line_two,ok_callback=null)
{
  console.log("preview_alert('"+line_one+"', '"+line_two+"')");
  const $plm = $('#preview-lock-modal');
  const plm = $plm[0];

  $plm.find('.line.one').html(line_one);
  $plm.find('.line.two').html(line_two);
  $plm.find('button').off('click').on('click',function() {
    plm.close();
    if(ok_callback) { ok_callback(); }
  });
  
  if(!plm.open) { 
    plm.showModal(); 
  }
}

let _admin_lock = AdminLock(
  admin_lock, 'preview-lock', lock_nonce, 
  {
    lostLock: function(locked_by) {
      preview_alert(
        "You have lost your lock on the Admin Dashboard to " + locked_by + ".",
        "The current preview may no longer reflect the newest survey layout."
      )
    },
    lockKeyChanged: function() { 
      preview_alert(
        "While you were away, someone else obtained and released a lock on the Admin Dashboard.",
        "You may want to reloaded the page to pick up any changes they may have made."
      );
    },
    lockExpiring: function() { 
      preview_alert(
        "You are about to lose your lock on the Admin Dashboard due to inactivity.",
        "Hit OK to try to retain it",
        function() { _admin_lock.jiggle(); }
      );
    },
  }
);
