$(function () {
    const form = $('#registration');
    if (!form.length) return;
    const phases = form.find('.phase');
    const steps = $('.step');
    const nav = form.find('.wizard-nav');
    const submit = form.find('[type=submit]');
    const finalControls = form.find('.final-controls');
    const descriptions = [
        'Tell us about yourself to get started.',
        'Share your current education and institution.',
        'Choose your course and confirm your details.'
    ];
    const titles = ['Personal information', 'Academic details', 'Interests and submission'];
    let current = 0;
    form.addClass('enhanced');
    nav.append(submit);

    function showPhase(index, focus) {
        current = index;
        $('#phase-title').text(titles[index]);
        $('#phase-description').text(descriptions[index]);
        form.find('.meter-label').text('Step ' + (index + 1) + ' of ' + phases.length);
        form.find('.meter-bars i').each(function (i) {
            $(this).toggleClass('filled', i <= index);
        });
        phases.prop('hidden', true).eq(index).prop('hidden', false);
        steps.removeClass('active completed').removeAttr('aria-current');
        steps.each(function (i) {
            $(this).toggleClass('completed', i < index).toggleClass('active', i === index);
            if (i === index) $(this).attr('aria-current', 'step');
        });
        nav.prop('hidden', false);
        nav.find('.back').prop('hidden', index === 0);
        nav.find('.next').prop('hidden', index === phases.length - 1);
        submit.prop('hidden', index !== phases.length - 1);
        finalControls.prop('hidden', index !== phases.length - 1);
        form.find('[type=reset]').prop('hidden', index !== phases.length - 1);
        $('#feedback').text('').prop('hidden', true);
        if (focus) {
            phases.eq(index).find(':input:visible').first().trigger('focus');
        }
    }
    function validatePhase(index) {
        const inputs = phases.eq(index).find(':input');
        for (const input of inputs) {
            if (!input.reportValidity()) return false;
            if (input.required && input.type === 'text' && !input.value.trim()) {
                input.setCustomValidity('Please enter a value.');
                input.reportValidity();
                input.setCustomValidity('');
                return false;
            }
        }
        return true;
    }
    nav.find('.next').on('click', function () {
        if (validatePhase(current) && current < phases.length - 1) showPhase(current + 1, true);
    });
    nav.find('.back').on('click', function () {
        if (current > 0) showPhase(current - 1, true);
    });
    form.on('submit', function (event) {
        if (current < phases.length - 1) {
            event.preventDefault();
            if (validatePhase(current)) showPhase(current + 1, true);
            return;
        }
        for (let i = 0; i < phases.length; i++) {
            if (!validatePhase(i)) {
                event.preventDefault();
                return;
            }
        }
        if (!finalControls.find('input')[0].checked) {
            event.preventDefault();
            finalControls.find('input')[0].reportValidity();
        }
    });
    form.on('keydown', 'input:not([type=checkbox])', function (event) {
        if (event.key === 'Enter' && current < phases.length - 1) {
            event.preventDefault();
            nav.find('.next').trigger('click');
        }
    });
    form.on('reset', function () {
        setTimeout(function () { showPhase(0, true); }, 0);
    });
    showPhase(0, false);
});
