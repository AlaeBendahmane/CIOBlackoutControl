/*document.addEventListener('DOMContentLoaded', () => {

  const id = document.querySelector('#agent_id');

  if (id) {
    id.addEventListener('input', () => {
      id.value = 'ID' + id.value
        .replace(/^ID/i, '')
        .replace(/[^0-9]/g, '')
        .slice(0, 6);
    });
  }

  const form = document.querySelector('[data-blackout-form]');

  if (form) {
    const start = form.querySelector('[name="start_datetime"]');
    const end = form.querySelector('[name="end_datetime"]');

    // Detect whether we are creating or finishing a blackout
    const isFinishing = form.action.includes('close.php');

    // Get start date from the hidden field in finish mode
    const startValue = isFinishing
      ? form.querySelector('[name="start_datetime_hidden"]')
      : start;

    const updateMin = () => {
      if (startValue?.value) {
        end.min = startValue.value;
      }
    };

    updateMin();

    if (start) {
      start.addEventListener('change', updateMin);
    }

    form.addEventListener('submit', (event) => {

      const startDate = startValue?.value;

      if (!isFinishing && !startDate) {
        event.preventDefault();
        alert('Please enter the start date and time.');
        return;
      }

      if (isFinishing && !end.value) {
        event.preventDefault();
        alert('Please enter the end date and time.');
        return;
      }

      if (end.value && startDate &&
        new Date(end.value) <= new Date(startDate)) {
        event.preventDefault();
        alert('The end date and time must be later than the start date and time.');
        return;
      }
    });
  }
});*/


document.addEventListener('DOMContentLoaded', function () {

  // AGENT ID FORMATTER
  const agentId = document.querySelector('#agent_id');

  if (agentId) {
    agentId.addEventListener('input', function () {
      agentId.value = 'ID' + agentId.value
        .replace(/^ID/i, '')
        .replace(/[^0-9]/g, '')
        .slice(0, 6);
    });
  }


  // BLACKOUT DATE VALIDATION
  const form = document.querySelector('[data-blackout-form]');

  if (!form) return;

  const start = form.querySelector('#start_datetime');
  const end = form.querySelector('#end_datetime');

  if (!start || !end) return;

  const isFinishing = form.action.includes('close.php');


  // Set the minimum end date
  function updateMinimumDate() {
    if (start.value) {
      end.min = start.value;
    } else {
      end.removeAttribute('min');
    }
  }


  // Validate dates
  function validateDates() {

    end.setCustomValidity('');

    const startValue = start.value;
    const endValue = end.value;

    // End date is required when finishing a blackout
    if (isFinishing && !endValue) {
      end.setCustomValidity(
        'Veuillez saisir la date et l’heure de fin.'
      );

      return false;
    }

    // If an end date is supplied, it must be later than start
    if (endValue && startValue && endValue <= startValue) {

      end.setCustomValidity(
        'La date de fin doit être après la date de début.'
      );

      return false;
    }

    return true;
  }


  // Initial validation setup
  updateMinimumDate();


  // When start date changes
  start.addEventListener('change', function () {
    updateMinimumDate();
    validateDates();
  });


  // When end date changes
  end.addEventListener('input', validateDates);
  end.addEventListener('change', validateDates);


  // Before submitting
  form.addEventListener('submit', function (event) {

    updateMinimumDate();

    if (!validateDates()) {
      event.preventDefault();
      end.reportValidity();
    }

  });

});

document.addEventListener('DOMContentLoaded', function () {
  const menuBtn = document.getElementById('historyMenuBtn');
  const dropdown = document.getElementById('historyDropdown');

  if (!menuBtn || !dropdown) return;

  menuBtn.addEventListener('click', function (event) {
    event.stopPropagation();

    dropdown.classList.toggle('show');

    menuBtn.setAttribute(
      'aria-expanded',
      dropdown.classList.contains('show')
    );
  });

  document.addEventListener('click', function (event) {
    if (!dropdown.contains(event.target) &&
      !menuBtn.contains(event.target)) {
      dropdown.classList.remove('show');
      menuBtn.setAttribute('aria-expanded', 'false');
    }
  });
});
