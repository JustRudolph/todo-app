import './bootstrap';

import Alpine from 'alpinejs';
import Sortable from 'sortablejs';

window.Alpine = Alpine;

Alpine.start();

// Drag & drop functionality for tasks
document.addEventListener('DOMContentLoaded', () => {
    const taskList = document.getElementById('task-list');
    
    if (taskList && taskList.querySelectorAll('.task-item').length > 0) {
        const transparentImg = new Image();
        transparentImg.src = 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==';

        Sortable.create(taskList, {
            animation: 150,
            handle: '.task-item',
            ghostClass: 'opacity-50',
            forceFallback: true,
            fallbackOnBody: true,
            fallbackTolerance: 5,
            onStart: function(evt) {
                const dataTransfer = evt?.originalEvent?.dataTransfer;
                if (dataTransfer && dataTransfer.setDragImage) {
                    dataTransfer.setDragImage(transparentImg, 0, 0);
                }
            },
            onEnd: function(evt) {
                const taskIds = Array.from(taskList.querySelectorAll('.task-item'))
                    .map(item => item.getAttribute('data-task-id'));
                
                // Save the new order via AJAX
                fetch('/tasks/reorder', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ order: taskIds }),
                })
                .then(response => response.json())
                .then(data => {
                    console.log('Order saved successfully');
                })
                .catch(error => {
                    console.error('Error saving order:', error);
                });
            }
        });
    }
});
