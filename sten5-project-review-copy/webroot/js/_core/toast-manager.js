// 🍋 ToastManager
function showSuccessToast(message = 'Success!') {
  Toastify({
    text: message,
    duration: 3000,
    close: true,
    gravity: "top",
    position: "right",
    backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)"
  }).showToast();
}

function showErrorToast(message = 'Something went wrong!') {
  Toastify({
    text: message,
    duration: 4000,
    close: true,
    gravity: "top",
    position: "right",
    backgroundColor: "linear-gradient(to right, #ff416c, #ff4b2b)"
  }).showToast();
}
