(function () {
    const dialog = document.getElementById('students-dialog');
    if (!dialog) return;
    const key = 'registration-form.students.v1';
    const list = document.getElementById('student-list');
    const search = document.getElementById('student-search');
    const count = document.getElementById('student-count');
    const status = document.getElementById('save-status');
    let records = [];
    let storageAvailable = true;
    try {
        const saved = JSON.parse(localStorage.getItem(key) || '[]');
        records = Array.isArray(saved) ? saved.filter(item => item && typeof item.id === 'string' && typeof item.name === 'string') : [];
    } catch (error) {
        storageAvailable = false;
    }
    const data = document.getElementById('student-record');
    if (data && storageAvailable) {
        try {
            const record = JSON.parse(data.textContent);
            if (!records.some(item => item.id === record.id)) {
                records.unshift(record);
                localStorage.setItem(key, JSON.stringify(records));
            }
            if (status) status.textContent = 'Student saved to this browser’s directory.';
        } catch (error) {
            storageAvailable = false;
        }
    }
    if (data && !storageAvailable && status) {
        status.textContent = 'The browser could not save this student. Check your browser storage settings.';
    }
    function render() {
        const query = search.value.trim().toLowerCase();
        const matches = records.filter(item =>
            String(item.name).toLowerCase().includes(query) ||
            String(item.course).toLowerCase().includes(query)
        );
        list.replaceChildren();
        count.textContent = storageAvailable
            ? matches.length + ' of ' + records.length + ' students'
            : 'Browser storage is unavailable.';
        if (!matches.length) {
            const empty = document.createElement('p');
            empty.className = 'directory-empty';
            empty.textContent = query ? 'No students match your search.' : 'No students registered in this browser yet.';
            list.append(empty);
            return;
        }
        matches.forEach(item => {
            const card = document.createElement('article');
            card.className = 'student-record';
            const name = document.createElement('h3');
            name.textContent = item.name;
            const details = document.createElement('p');
            details.textContent = [item.course, item.qualification, item.mode, item.session].filter(Boolean).join(' · ');
            card.append(name, details);
            list.append(card);
        });
    }
    document.querySelectorAll('.students-trigger').forEach(button => {
        button.addEventListener('click', function () {
            search.value = '';
            render();
            dialog.showModal();
            search.focus();
        });
    });
    dialog.querySelector('.close-students').addEventListener('click', () => dialog.close());
    search.addEventListener('input', render);
    dialog.addEventListener('click', event => {
        if (event.target === dialog) {
            const bounds = dialog.getBoundingClientRect();
            if (event.clientX < bounds.left || event.clientX > bounds.right ||
                event.clientY < bounds.top || event.clientY > bounds.bottom) dialog.close();
        }
    });
})();
