export function handler(button) {
  button.addEventListener('click', async function(e) {
    e.preventDefault();
    
    const csrfToken = document.querySelector('meta[name="csrfToken"]').content;
    const attachmentId = button.dataset.attachmentId;
    
    if (!attachmentId) {
      console.error('Missing attachment ID!');
      return;
    }

    if (confirm('Are you sure you want to detach this media?')) {
      try {
        const response = await fetch(`/detach/record/Attachments/${attachmentId}`, {
          method: 'POST',
          headers: { 'X-CSRF-Token': csrfToken }
        });
        
        if (response.ok) {
          button.closest('.col').style.opacity = '0';
          setTimeout(() => button.closest('.col').remove(), 300);
          showSuccessToast?.();
        }
      } catch (error) {
        showErrorToast?.();
      }
    }
  });
}