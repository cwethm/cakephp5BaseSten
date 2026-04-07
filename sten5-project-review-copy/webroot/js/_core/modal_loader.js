export function handler(trigger) {
  trigger.addEventListener('click', function(e) {
    e.preventDefault();
    
    const url = trigger.dataset.url;
    const mode = trigger.dataset.mode || 'form';
    const modal = document.getElementById('dynamicModal');
    
    // ... rest of your modal loading logic ...
  });
}