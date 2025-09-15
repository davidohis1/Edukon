document.addEventListener('DOMContentLoaded', () => {
    const modulesContainer = document.getElementById('modules-container');
    const addModuleBtn = document.getElementById('add-module-btn');
    const moduleTemplate = document.getElementById('module-template');
    const submoduleTemplate = document.getElementById('submodule-template');
    const courseId = document.querySelector('input[name="course-id"]').value;

    // Function to handle saving a module or submodule
    const saveItem = async (type, itemElement) => {
        const formData = new FormData();
        formData.append('course_id', courseId);
        formData.append('action', `save_${type}`);
        
        let itemId = itemElement.dataset[`${type}Id`];
        let titleInput = itemElement.querySelector(`.${type}-title-input`);

        if (itemId !== 'new') {
            formData.append(`${type}_id`, itemId);
        }
        
        formData.append('title', titleInput.value);

        if (type === 'submodule') {
            const videoInput = itemElement.querySelector('.submodule-video-input');
            if (videoInput.files.length > 0) {
                formData.append('video_file', videoInput.files[0]);
            }
            const moduleId = itemElement.closest('.module').dataset.moduleId;
            formData.append('module_id', moduleId);
        } else if (type === 'module') {
            // New modules need a course ID
            formData.append('course_id', courseId);
        }

        try {
            const response = await fetch('logic/manage_modules.php', {
                method: 'POST',
                body: formData,
            });
            const result = await response.json();

            if (result.success) {
                alert(`${type.charAt(0).toUpperCase() + type.slice(1)} saved successfully!`);
                if (itemId === 'new') {
                    itemElement.dataset[`${type}Id`] = result.new_id;
                    itemElement.querySelector('.save-btn').textContent = `Update ${type.charAt(0).toUpperCase() + type.slice(1)}`;
                }
            } else {
                alert(`Error saving ${type}: ` + result.message);
            }
        } catch (error) {
            console.error('Error:', error);
            alert('An unexpected error occurred. Please try again.');
        }
    };

    // Event listener for adding a new module
    if (addModuleBtn) {
        addModuleBtn.addEventListener('click', () => {
            const newModule = moduleTemplate.content.cloneNode(true).firstElementChild;
            modulesContainer.appendChild(newModule);
        });
    }

    // Event delegation for all module and submodule actions
    if (modulesContainer) {
        modulesContainer.addEventListener('click', (event) => {
            // Handle "Add Submodule" button click
            if (event.target.classList.contains('add-submodule') || event.target.closest('.add-submodule')) {
                const addBtn = event.target.closest('.add-submodule');
                const moduleElement = addBtn.closest('.module');
                const newSubmodule = submoduleTemplate.content.cloneNode(true).firstElementChild;
                moduleElement.querySelector('.submodules-list').appendChild(newSubmodule);
            }

            // Handle "Save Module" button click
            if (event.target.classList.contains('save-module-btn') || event.target.closest('.save-module-btn')) {
                const saveBtn = event.target.closest('.save-module-btn');
                const moduleElement = saveBtn.closest('.module');
                saveItem('module', moduleElement);
            }

            // Handle "Save Submodule" button click
            if (event.target.classList.contains('save-submodule-btn') || event.target.closest('.save-submodule-btn')) {
                const saveBtn = event.target.closest('.save-submodule-btn');
                const submoduleElement = saveBtn.closest('.submodule');
                saveItem('submodule', submoduleElement);
            }

            // Handle "Remove Module" button click
            if (event.target.classList.contains('remove-module') || event.target.closest('.remove-module')) {
                const removeBtn = event.target.closest('.remove-module');
                const moduleElement = removeBtn.closest('.module');
                const moduleId = moduleElement.dataset.moduleId;

                if (moduleId !== 'new' && confirm("Are you sure you want to delete this module? This cannot be undone.")) {
                    fetch('logic/manage_modules.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: `action=delete_module&module_id=${moduleId}`
                    })
                    .then(response => response.json())
                    .then(result => {
                        if (result.success) {
                            moduleElement.remove();
                            alert('Module deleted successfully!');
                        } else {
                            alert('Error deleting module: ' + result.message);
                        }
                    })
                    .catch(error => alert('An error occurred.'));
                } else if (moduleId === 'new') {
                    moduleElement.remove();
                }
            }

            // Handle "Remove Submodule" button click
            if (event.target.classList.contains('remove-submodule') || event.target.closest('.remove-submodule')) {
                const removeBtn = event.target.closest('.remove-submodule');
                const submoduleElement = removeBtn.closest('.submodule');
                const submoduleId = submoduleElement.dataset.submoduleId;

                if (submoduleId !== 'new' && confirm("Are you sure you want to delete this submodule? This cannot be undone.")) {
                    fetch('logic/manage_modules.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: `action=delete_submodule&submodule_id=${submoduleId}`
                    })
                    .then(response => response.json())
                    .then(result => {
                        if (result.success) {
                            submoduleElement.remove();
                            alert('Submodule deleted successfully!');
                        } else {
                            alert('Error deleting submodule: ' + result.message);
                        }
                    })
                    .catch(error => alert('An error occurred.'));
                } else if (submoduleId === 'new') {
                    submoduleElement.remove();
                }
            }
        });
    }
});