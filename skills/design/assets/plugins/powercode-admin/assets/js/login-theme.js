/**
 * POWERCode Admin - Login Page JS
 *
 * @package POWERCode_Admin
 * @version 3.0.0
 */

document.addEventListener('DOMContentLoaded', function() {
  'use strict';

  var pwdInput = document.getElementById('user_pass');
  // WordPress ya dibuja su propio botón de mostrar/ocultar: no duplicar controles.
  if (pwdInput && !document.querySelector('.wp-hide-pw')) {
    var wrap = pwdInput.parentNode;
    if (wrap) {
      wrap.style.position = 'relative';

      var toggleBtn = document.createElement('button');
      toggleBtn.type = 'button';
      toggleBtn.setAttribute('aria-label', 'Mostrar contraseña');
      toggleBtn.style.cssText = 'position:absolute; right:10px; top:50%; transform:translateY(-50%); background:none; border:none; color:var(--pc-text-muted, #94a3b8); cursor:pointer; font-size:14px; padding:4px;';
      toggleBtn.innerHTML = '<i class="fa-solid fa-eye"></i>';

      toggleBtn.addEventListener('click', function(e) {
        e.preventDefault();
        var isPwd = pwdInput.type === 'password';
        pwdInput.type = isPwd ? 'text' : 'password';
        toggleBtn.innerHTML = isPwd ? '<i class="fa-solid fa-eye-slash"></i>' : '<i class="fa-solid fa-eye"></i>';
      });

      wrap.appendChild(toggleBtn);
    }
  }
});
