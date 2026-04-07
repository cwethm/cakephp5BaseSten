// 🍋 Auto-attach CSRF Token to every AJAX request
$(document).ready(function() {
  const csrfToken = $('meta[name="csrfToken"]').attr('content');

  if (csrfToken) {
    $.ajaxSetup({
      headers: {
        'X-CSRF-Token': csrfToken
      }
    });
  } else {
    console.warn('⚠️ CSRF Token missing in meta tag!');
  }
});
