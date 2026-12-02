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


document.addEventListener('DOMContentLoaded', function () {
  const dateInputs = document.querySelectorAll(
    'input[type="datetime-local"], input[type="date"]'
  );

  dateInputs.forEach(function (input) {

    input.addEventListener('click', function () {
      if (typeof input.showPicker === 'function') {
        input.showPicker();
      }
    });

  });

});

document.addEventListener('DOMContentLoaded', function () {

  const copyBtn = document.getElementById('copyExcelBtn');

  if (!copyBtn) return;

  copyBtn.addEventListener('click', async function () {

    const originalText = copyBtn.innerHTML;

    try {

      copyBtn.disabled = true;
      copyBtn.innerHTML = 'Copie...';

      const response = await fetch(copyBtn.dataset.url);

      if (!response.ok) {
        throw new Error('Erreur lors de la récupération des données.');
      }

      const data = await response.text();

      await navigator.clipboard.writeText(data);

      const count = data.trim() === ''
        ? 0
        : data.split('\n').length;
      Swal.fire({
        toast: true,
        position: "top-end",
        title: `${count} ligne(s) copiée(s) ! Collez dans Excel avec Ctrl+V.`,
        showConfirmButton: false,
        timer: 1500,
        customClass: {
          popup: "compact-toast",
          title: "compact-toast-title"
        }
      });
    } catch (error) {
      console.log(' Erreur : impossible de copier les données.');
    } finally {
      copyBtn.disabled = false;
      copyBtn.innerHTML = originalText;
    }
  });

});