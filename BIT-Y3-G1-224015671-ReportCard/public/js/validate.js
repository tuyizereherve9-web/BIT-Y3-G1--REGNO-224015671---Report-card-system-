// Client-side form validation (the server validates again, this only gives faster feedback).
// A form with the attribute data-validate is checked before it is sent.
document.addEventListener('DOMContentLoaded', function () {
  var forms = document.querySelectorAll('form[data-validate]');

  function showError(field, message) {
    var box = field.parentNode.querySelector('.field-error');
    if (!box) {
      box = document.createElement('small');
      box.className = 'field-error';
      field.parentNode.appendChild(box);
    }
    box.textContent = message;
    if (message) { field.classList.add('invalid'); } else { field.classList.remove('invalid'); }
  }

  // Returns true when the field is valid
  function checkField(field) {
    var label = field.getAttribute('data-label') || field.name;
    var value = field.value.trim();
    var message = '';

    if (field.hasAttribute('required') && value === '') {
      message = label + ' is required.';
    } else if (value !== '') {
      if (field.type === 'email' && !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(value)) {
        message = 'Enter a valid email address.';
      } else if (field.getAttribute('minlength') && field.value.length < parseInt(field.getAttribute('minlength'), 10)) {
        message = label + ' must be at least ' + field.getAttribute('minlength') + ' characters.';
      } else if (field.type === 'number') {
        var n = Number(value);
        var min = field.getAttribute('min');
        var max = field.getAttribute('max');
        if (isNaN(n) || (min !== null && n < Number(min)) || (max !== null && n > Number(max))) {
          message = label + ' must be a number from ' + min + ' to ' + max + '.';
        }
      } else if (field.getAttribute('data-pattern') && !new RegExp(field.getAttribute('data-pattern')).test(value)) {
        message = field.getAttribute('data-pattern-msg') || (label + ' is not valid.');
      } else if (field.getAttribute('data-match')) {
        var other = document.getElementById(field.getAttribute('data-match'));
        if (other && other.value !== field.value) { message = 'Passwords do not match.'; }
      }
    }
    showError(field, message);
    return message === '';
  }

  for (var i = 0; i < forms.length; i++) {
    (function (form) {
      var fields = form.querySelectorAll('input:not([type=hidden]), select, textarea');

      form.addEventListener('submit', function (event) {
        var firstBad = null;
        for (var j = 0; j < fields.length; j++) {
          if (!checkField(fields[j]) && firstBad === null) { firstBad = fields[j]; }
        }
        if (firstBad) {
          event.preventDefault();
          firstBad.focus();
        }
      });

      for (var k = 0; k < fields.length; k++) {
        fields[k].addEventListener('blur', function () { checkField(this); });
        fields[k].addEventListener('input', function () { if (this.classList.contains('invalid')) { checkField(this); } });
      }
    })(forms[i]);
  }
});
