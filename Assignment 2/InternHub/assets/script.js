$(function () {
  const today = new Date();
  const isoToday = new Date(today.getTime() - today.getTimezoneOffset() * 60000).toISOString().slice(0,10);
  $('#dob').attr('max', isoToday);
  $('#year10,#year12').attr('max', today.getFullYear());
  $('#grad_year').attr('min', today.getFullYear()).attr('max', today.getFullYear()+9);

  function ageFromDob(value) {
    if (!value) return '';
    const birth = new Date(value + 'T00:00:00');
    let age = today.getFullYear() - birth.getFullYear();
    const month = today.getMonth() - birth.getMonth();
    if (month < 0 || (month === 0 && today.getDate() < birth.getDate())) age--;
    return age >= 0 ? age : '';
  }
  $('#dob').on('change input', function () {
    const age = ageFromDob(this.value);
    $('#age').val(age === '' ? '' : age);
    if (age !== '' && (age < 18 || age > 60)) setError($('#dob'), 'Applicants must be at least 18 years old.');
    else clearError($('#dob'));
  });
  function calculate(level) {
    const max = Number($('#max'+level).val()), marks = Number($('#marks'+level).val());
    const output = $('#percent'+level);
    if ($('#max'+level).val() !== '' && $('#marks'+level).val() !== '' && max > 0 && marks >= 0 && marks <= max) {
      output.text((marks / max * 100).toFixed(2) + '%');
      clearError($('#marks'+level));
    } else {
      output.text('—');
      if ($('#marks'+level).val() !== '' && $('#max'+level).val() !== '' && (marks > max || marks < 0)) setError($('#marks'+level), 'Marks must be between 0 and maximum marks.');
    }
  }
  ['10','12'].forEach(level => $('#max'+level+',#marks'+level).on('input', () => calculate(level)));
  $('input[name="work_mode"]').on('change', function () {
    const needsLocation = this.value !== 'Remote';
    $('#locationField').toggleClass('hidden', !needsLocation);
    $('#preferred_location').prop('required', needsLocation);
  });
  $('#cover_letter').on('input', function () { $('#coverCount').text(this.value.length + ' / 1000'); });
  $('#phone').on('input', function () { this.value = this.value.replace(/\D/g,'').slice(0,10); });
  $('#pincode').on('input', function () { this.value = this.value.replace(/\D/g,'').slice(0,6); });

  function setError($input, message) {
    $input.addClass('invalid');
    $input.closest('.field').find('.error').first().text(message);
  }
  function clearError($input) {
    $input.removeClass('invalid');
    $input.closest('.field').find('.error').first().text('');
  }
  $('#applicationForm input, #applicationForm select, #applicationForm textarea').on('input change', function () {
    if (this.type === 'checkbox' || this.type === 'radio') return;
    if (this.checkValidity()) clearError($(this));
  });

  $('#applicationForm').on('submit', function (event) {
    let valid = true;
    $('.error').text('');
    $('.invalid').removeClass('invalid');
    const form = this;
    $(form).find(':input[required]').each(function () {
      if (this.type === 'radio') {
        if (!$('input[name="'+this.name+'"]:checked').length) {
          $(this).closest('.field').find('.error').first().text('Please select an option.');
          valid = false;
        }
      } else if (!this.checkValidity()) {
        let message = this.validationMessage || 'Please check this field.';
        if (this.validity.valueMissing) message = 'This field is required.';
        if (this.validity.typeMismatch) message = 'Enter a valid value.';
        if (this.validity.patternMismatch) message = 'Please follow the required format.';
        setError($(this), message); valid = false;
      }
    });
    if (!$('input[name="skills[]"]:checked').length) { $('#skillsError').text('Select at least one technical skill.'); valid = false; }
    if ($('#cover_letter').val().length > 0 && $('#cover_letter').val().length < 50) { setError($('#cover_letter'), 'Please write at least 50 characters, or leave it blank.'); valid = false; }
    const age = ageFromDob($('#dob').val());
    if (age !== '' && age < 18) { setError($('#dob'), 'Applicants must be at least 18 years old.'); valid = false; }
    if ($('#year10').val() && $('#year12').val() && Number($('#year10').val()) >= Number($('#year12').val())) { setError($('#year12'), '12th passing year must be later than 10th.'); valid = false; }
    if ($('#marks10').val() !== '' && Number($('#marks10').val()) > Number($('#max10').val())) { setError($('#marks10'), 'Marks cannot exceed maximum marks.'); valid = false; }
    if ($('#marks12').val() !== '' && Number($('#marks12').val()) > Number($('#max12').val())) { setError($('#marks12'), 'Marks cannot exceed maximum marks.'); valid = false; }
    if ($('#resume')[0].files.length) {
      const file = $('#resume')[0].files[0];
      if (!/\.pdf$/i.test(file.name) || file.size > 2*1024*1024) { setError($('#resume'), 'Upload a PDF file no larger than 2 MB.'); valid = false; }
    }
    if (!valid) {
      event.preventDefault();
      const first = $('.error').filter(function(){return $(this).text().trim() !== '';}).first();
      if (first.length) $('html,body').animate({scrollTop:first.closest('.field,.declaration').offset().top-100},300);
    } else {
      $('.submit-btn').addClass('loading').prop('disabled', true).html('Submitting application <span>…</span>');
    }
  });


  // Search and count the grouped technical skill choices.
  const skillSearch = document.getElementById('skillSearch');
  const skillGroups = document.getElementById('skillGroups');
  const skillCount = document.getElementById('selectedSkillCount');

  function updateSkillCount() {
    const count = document.querySelectorAll('input[name="skills[]"]:checked').length;
    if (skillCount) skillCount.textContent = count + (count === 1 ? ' selected' : ' selected');
  }
  if (skillSearch && skillGroups) {
    skillSearch.addEventListener('input', function () {
      const term = this.value.trim().toLowerCase();
      skillGroups.querySelectorAll('.skill-group').forEach(group => {
        let visible = 0;
        group.querySelectorAll('.check-chip').forEach(chip => {
          const match = chip.textContent.toLowerCase().includes(term);
          chip.style.display = match ? '' : 'none';
          if (match) visible++;
        });
        group.style.display = visible ? '' : 'none';
      });
    });
    skillGroups.addEventListener('change', function (event) {
      if (event.target.matches('input[name="skills[]"]')) updateSkillCount();
    });
    updateSkillCount();
  }

  const sections = $('.form-section');
  $(window).on('scroll', function () {
    const midpoint = $(window).scrollTop() + $(window).height()*0.45;
    let active = 0;
    sections.each(function(i){ if ($(this).offset().top <= midpoint) active = i; });
    $('#progressBar').css('width', ((active+1)/sections.length*100)+'%');
  });
});
