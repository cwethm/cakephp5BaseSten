// 🍋 Watch the DOM for new dynamic elements
const observer = new MutationObserver(function(mutationsList, observer) {
  mutationsList.forEach(function(mutation) {
    if (mutation.type === 'childList' && mutation.addedNodes.length) {
      mutation.addedNodes.forEach(function(node) {
        if (node.nodeType === 1) { // Element
          if (node.classList.contains('detach-button')) {
            console.log('🍋 New Detach Button added, binding events if needed.');
            // You can re-bind events here if needed
          }
        }
      });
    }
  });
});

observer.observe(document.body, {
  childList: true,
  subtree: true
});
