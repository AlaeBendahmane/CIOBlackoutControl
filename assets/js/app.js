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

    try {

      copyBtn.disabled = true;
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
        timer: 2000,
        customClass: {
          popup: "compact-toast",
          title: "compact-toast-title"
        }
      });
    } catch (error) {
      console.log(' Erreur : impossible de copier les données.');
    } finally {
      copyBtn.disabled = false;
    }
  });

});

document.addEventListener('DOMContentLoaded', function () {
  const manageBtn = document.getElementById('manageAgentsBtn');

  if (!manageBtn) return;

  const csrfToken = document.querySelector('meta[name="agents-csrf"]').content;
  let agents = JSON.parse(
    document.getElementById('agents-data').textContent
  );
  function escapeHTML(value) {
    return String(value ?? '').replace(/[&<>"']/g, function (char) {
      return {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
      }[char];
    });
  }

  function updateCounter() {
    const counter = document.getElementById('totalAgentsCount');

    if (!counter) return;

    const active = agents.filter(a => Number(a.is_active) === 1).length;
    counter.textContent = `${active}/${agents.length}`;
  }

  function agentsTable(search = '') {
    const filtered = agents.filter(agent => {
      const text = [
        agent.agent_id,
        agent.name,
        agent.firstName
      ].join(' ').toLowerCase();

      return text.includes(search.toLowerCase());
    });

    if (!filtered.length) {
      return '<tr><td colspan="5" class="agents-empty">Aucun agent trouvé.</td></tr>';
    }

    return filtered.map(agent => {
      const active = Number(agent.is_active) === 1;

      return `
                <tr>
                    <td><strong>${escapeHTML(agent.agent_id)}</strong></td>
                    <td>${escapeHTML(agent.name)}</td>
                    <td>${escapeHTML(agent.firstName)}</td>
                    <td>
                        <span class="agent-status ${active ? 'active' : 'inactive'}">
                            ${active ? 'Actif' : 'Désactivé'}
                        </span>
                    </td>
                    <td class="agent-actions">
                        <button type="button" class="agent-edit"
                            data-action="edit" data-id="${Number(agent.id)}">
                            Modifier
                        </button>

                        <button type="button"
                            class="${active ? 'agent-deactivate' : 'agent-activate'}"
                            data-action="${active ? 'deactivate' : 'activate'}"
                            data-id="${Number(agent.id)}">
                            ${active ? 'Désactiver' : 'Activer'}
                        </button>
                    </td>
                </tr>
            `;
    }).join('');
  }

  async function sendAction(data) {
    const response = await fetch('agent_action.php', {
      method: 'POST',
      body: data
    });

    const result = await response.json();

    if (!response.ok || !result.success) {
      throw new Error(result.message || 'Une erreur est survenue.');
    }

    agents = result.agents;
    updateCounter();

    return result;
  }

  function showAgents(search = '') {
    Swal.fire({
      title: 'Gestion des agents',
      width: '950px',
      showConfirmButton: false,
      showCloseButton: true,
      customClass: {
        popup: 'agents-swal-popup'
      },
      html: `
                <div class="agents-toolbar">
                    <input type="text" id="agentSearch"
                        placeholder="Rechercher un agent...">

                    <button type="button" id="addAgentBtn">
                        + Ajouter un agent
                    </button>
                </div>

                <div class="agents-table-wrap">
                    <table class="agents-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nom</th>
                                <th>Prénom</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="agentsTableBody">
                            ${agentsTable(search)}
                        </tbody>
                    </table>
                </div>
            `,
      didOpen: () => {
        const searchInput = document.getElementById('agentSearch');
        const tableBody = document.getElementById('agentsTableBody');

        searchInput.value = search;

        searchInput.addEventListener('input', () => {
          tableBody.innerHTML = agentsTable(searchInput.value);
        });

        document.getElementById('addAgentBtn')
          .addEventListener('click', () => agentForm());

        tableBody.addEventListener('click', event => {
          const button = event.target.closest('button[data-action]');
          if (!button) return;

          const id = Number(button.dataset.id);
          const action = button.dataset.action;

          if (action === 'edit') {
            const agent = agents.find(a => Number(a.id) === id);
            if (agent) agentForm(agent);
          } else {
            changeStatus(id, action);
          }
        });
      }
    });
  }

  function agentForm(agent = null) {
    const editing = !!agent;
    Swal.close();
    Swal.fire({
      title: editing ? 'Modifier un agent' : 'Ajouter un agent',
      showCancelButton: true,
      confirmButtonText: editing ? 'Enregistrer' : 'Ajouter',
      cancelButtonText: 'Annuler',
      focusConfirm: false,
      html: `
                <div class="agent-form">
                    <label>ID Agent</label>
                    <input id="formAgentId" class="swal2-input"
                        placeholder="ID123456"
                        maxlength="8"
                        value="${editing ? escapeHTML(agent.agent_id) : ''}">

                    <label>Nom</label>
                    <input id="formAgentName" class="swal2-input"
                        placeholder="Nom"
                        value="${editing ? escapeHTML(agent.name) : ''}">

                    <label>Prénom</label>
                    <input id="formAgentFirstName" class="swal2-input"
                        placeholder="Prénom"
                        value="${editing ? escapeHTML(agent.firstName) : ''}">
                </div>
            `,
      preConfirm: async () => {
        const agentId = document.getElementById('formAgentId').value.trim().toUpperCase();
        const name = document.getElementById('formAgentName').value.trim();
        const firstName = document.getElementById('formAgentFirstName').value.trim();

        if (!/^ID[0-9]{6}$/.test(agentId)) {
          Swal.showValidationMessage('Format ID invalide. Exemple : ID123456.');
          return false;
        }

        if (!name || !firstName) {
          Swal.showValidationMessage('Veuillez remplir tous les champs.');
          return false;
        }

        const data = new FormData();
        data.append('csrf_token', csrfToken);
        data.append('action', editing ? 'update' : 'add');
        data.append('agent_pk', editing ? agent.id : '');
        data.append('agent_id', agentId);
        data.append('name', name);
        data.append('firstName', firstName);

        try {
          return await sendAction(data);
        } catch (error) {
          Swal.showValidationMessage(error.message);
          return false;
        }
      }
    }).then(result => {
      if (result.isConfirmed && result.value) {
        Swal.fire({
          icon: 'success',
          title: 'Succès',
          text: result.value.message,
          timer: 1300,
          showConfirmButton: false
        }).then(() => showAgents());
      } else {
        showAgents();
      }
    });
  }

  function changeStatus(id, action) {
    const deactivate = action === 'deactivate';

    Swal.close();

    Swal.fire({
      title: deactivate ? 'Désactiver cet agent ?' : 'Réactiver cet agent ?',
      text: deactivate
        ? 'Cet agent ne pourra plus se connecter.'
        : 'Cet agent pourra de nouveau se connecter.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: deactivate ? 'Désactiver' : 'Réactiver',
      cancelButtonText: 'Annuler'
    }).then(async result => {

      // If cancelled, reopen the agents list
      if (!result.isConfirmed) {
        showAgents();
        return;
      }

      const data = new FormData();
      data.append('csrf_token', csrfToken);
      data.append('action', action);
      data.append('agent_pk', id);

      try {
        const response = await sendAction(data);

        await Swal.fire({
          icon: 'success',
          title: 'Succès',
          text: response.message,
          timer: 1200,
          showConfirmButton: false
        });

        showAgents();

      } catch (error) {
        await Swal.fire('Erreur', error.message, 'error');
        showAgents();
      }
    });
  }

  manageBtn.addEventListener('click', () => showAgents());
});

document.addEventListener('DOMContentLoaded', function () {
  const manageAdminsBtn = document.getElementById('manageAdminsBtn');

  if (!manageAdminsBtn) return;

  const csrfToken = document.querySelector(
    'meta[name="admins-csrf"]'
  ).content;

  let admins = JSON.parse(
    document.getElementById('admins-data').textContent
  );

  function escapeAdminHTML(value) {
    return String(value ?? '').replace(/[&<>"']/g, function (char) {
      return {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
      }[char];
    });
  }

  function updateAdminsCounter() {
    const counter = document.getElementById('totalAdminsCount');

    if (!counter) return;

    const active = admins.filter(
      admin => Number(admin.is_active) === 1
    ).length;

    counter.textContent = `${active}/${admins.length}`;
  }

  function adminsTable(search = '') {
    const filtered = admins.filter(admin =>
      admin.username.toLowerCase().includes(search.toLowerCase())
    );

    if (!filtered.length) {
      return `
                <div class="admins-empty">
                    Aucun administrateur trouvé.
                </div>
            `;
    }

    return `
            <div class="admins-table-wrap">
                <table class="admins-table">
                    <thead>
                        <tr>
                            <th>Nom d'utilisateur</th>
                            <th>Date de création</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${filtered.map(admin => {
      const active = Number(admin.is_active) === 1;

      return `
                                <tr>
                                    <td>
                                        <strong>${escapeAdminHTML(admin.username)}</strong>
                                    </td>

                                    <td>
                                        ${escapeAdminHTML(admin.created_at)}
                                    </td>

                                    <td>
                                        <span class="admin-status ${active ? 'active' : 'inactive'}">
                                            ${active ? 'Actif' : 'Inactif'}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="admin-actions">
                                            <button
                                                type="button"
                                                class="admin-edit-btn"
                                                data-action="edit"
                                                data-id="${Number(admin.id)}"
                                            >
                                                Modifier
                                            </button>

                                            <button
                                                type="button"
                                                class="${active ? 'admin-deactivate-btn' : 'admin-activate-btn'}"
                                                data-action="${active ? 'deactivate' : 'activate'}"
                                                data-id="${Number(admin.id)}"
                                            >
                                                ${active ? 'Désactiver' : 'Activer'}
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            `;
    }).join('')}
                    </tbody>
                </table>
            </div>
        `;
  }

  async function sendAdminAction(data) {
    const response = await fetch('admin_action.php', {
      method: 'POST',
      body: data
    });

    const result = await response.json();

    if (!response.ok || !result.success) {
      throw new Error(result.message || 'Une erreur est survenue.');
    }

    admins = result.admins;
    updateAdminsCounter();

    return result;
  }

  function showAdmins(search = '') {
    Swal.fire({
      title: 'Gestion des administrateurs',
      html: `
                <div class="admins-toolbar">
                    <input
                        type="text"
                        id="adminSearch"
                        placeholder="Rechercher un administrateur..."
                        value="${escapeAdminHTML(search)}"
                    >

                    <button type="button" id="addAdminBtn">
                        + Ajouter un administrateur
                    </button>
                </div>

                <div id="adminsTableContent">
                    ${adminsTable(search)}
                </div>
            `,
      width: 1050,
      showConfirmButton: false,
      showCloseButton: true,
      customClass: {
        popup: 'admins-swal-popup'
      },
      didOpen: () => {
        const searchInput = document.getElementById('adminSearch');
        const addBtn = document.getElementById('addAdminBtn');
        const tableContent = document.getElementById('adminsTableContent');

        searchInput.addEventListener('input', function () {
          tableContent.innerHTML = adminsTable(this.value);
        });

        addBtn.addEventListener('click', function () {
          adminForm();
        });

        tableContent.addEventListener('click', function (event) {
          const button = event.target.closest('button[data-action]');

          if (!button) return;

          const id = Number(button.dataset.id);
          const action = button.dataset.action;

          if (action === 'edit') {
            const admin = admins.find(item => Number(item.id) === id);

            if (admin) adminForm(admin);
          } else {
            changeAdminStatus(id, action);
          }
        });
      }
    });
  }

  function adminForm(admin = null) {
    const editing = Boolean(admin);

    Swal.fire({
      title: editing ? 'Modifier l’administrateur' : 'Ajouter un administrateur',
      width: 520,
      showCancelButton: true,
      confirmButtonText: editing ? 'Enregistrer' : 'Ajouter',
      cancelButtonText: 'Annuler',
      focusConfirm: false,
      customClass: {
        popup: 'admins-swal-popup'
      },
      html: `
                <div class="admin-form">
                    <label for="adminUsername">Nom d'utilisateur</label>
                    <input
                        id="adminUsername"
                        class="swal2-input"
                        maxlength="80"
                        value="${editing ? escapeAdminHTML(admin.username) : ''}"
                        placeholder="Nom d'utilisateur"
                    >

                    <label for="adminPassword">
                        ${editing ? 'Nouveau mot de passe (facultatif)' : 'Mot de passe'}
                    </label>

                    <input
                        id="adminPassword"
                        class="swal2-input"
                        type="password"
                        placeholder="${editing ? 'Laisser vide pour conserver le mot de passe' : '8 caractères minimum'}"
                        autocomplete="new-password"
                    >
                </div>
            `,
      preConfirm: () => {
        const username = document.getElementById('adminUsername').value.trim();
        const password = document.getElementById('adminPassword').value;

        if (!username) {
          Swal.showValidationMessage('Veuillez saisir un nom d’utilisateur.');
          return false;
        }

        if (!editing && password.length < 8) {
          Swal.showValidationMessage('Le mot de passe doit contenir au moins 8 caractères.');
          return false;
        }

        if (editing && password !== '' && password.length < 8) {
          Swal.showValidationMessage('Le nouveau mot de passe doit contenir au moins 8 caractères.');
          return false;
        }

        return { username, password };
      }
    }).then(async result => {
      if (!result.isConfirmed) {
        showAdmins();
        return;
      }

      const data = new FormData();

      data.append('csrf_token', csrfToken);
      data.append('action', editing ? 'update' : 'add');
      data.append('username', result.value.username);
      data.append('password', result.value.password);

      if (editing) {
        data.append('admin_pk', admin.id);
      }

      try {
        const response = await sendAdminAction(data);

        await Swal.fire({
          icon: 'success',
          title: 'Succès',
          text: response.message,
          timer: 1300,
          showConfirmButton: false
        });

        showAdmins();
      } catch (error) {
        await Swal.fire('Erreur', error.message, 'error');
        showAdmins();
      }
    });
  }

  async function changeAdminStatus(id, action) {
    const admin = admins.find(item => Number(item.id) === id);

    if (!admin) return;

    const isDeactivating = action === 'deactivate';

    const result = await Swal.fire({
      title: isDeactivating ? 'Désactiver ce compte ?' : 'Réactiver ce compte ?',
      text: `Voulez-vous ${isDeactivating ? 'désactiver' : 'réactiver'} le compte de ${admin.username} ?`,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: isDeactivating ? 'Désactiver' : 'Réactiver',
      cancelButtonText: 'Annuler',
      confirmButtonColor: isDeactivating ? '#C1502E' : '#1D5C63'
    });

    if (!result.isConfirmed) {
      showAdmins();
      return;
    }

    const data = new FormData();

    data.append('csrf_token', csrfToken);
    data.append('action', action);
    data.append('admin_pk', id);

    try {
      const response = await sendAdminAction(data);

      await Swal.fire({
        icon: 'success',
        title: 'Succès',
        text: response.message,
        timer: 1200,
        showConfirmButton: false
      });

      showAdmins();
    } catch (error) {
      await Swal.fire('Erreur', error.message, 'error');
      showAdmins();
    }
  }

  manageAdminsBtn.addEventListener('click', function () {
    showAdmins();
  });

  updateAdminsCounter();
});

document.addEventListener('DOMContentLoaded', function () {
  const clearBtn = document.getElementById('clearHistoryBtn');

  if (!clearBtn) return;

  const csrfToken = document.querySelector('meta[name="agents-csrf"]')?.content
    || document.querySelector('meta[name="admins-csrf"]')?.content;

  clearBtn.addEventListener('click', async function (event) {
    event.preventDefault();

    const confirmation = await Swal.fire({
      title: 'Vider l’historique ?',
      text: 'Tous les enregistrements visibles seront masqués. Ils resteront conservés dans la base de données.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Oui, vider',
      cancelButtonText: 'Annuler',
      confirmButtonColor: '#C1502E'
    });

    if (!confirmation.isConfirmed) return;

    try {
      const formData = new FormData();
      formData.append('csrf_token', csrfToken);

      const response = await fetch('clear_history.php', {
        method: 'POST',
        body: formData
      });

      const result = await response.json();

      if (!response.ok || !result.success) {
        throw new Error(result.message || 'Une erreur est survenue.');
      }

      await Swal.fire({
        icon: 'success',
        title: 'Historique vidé',
        text: `${result.count} enregistrement(s) masqué(s).`,
        timer: 1500,
        showConfirmButton: false
      });

      window.location.reload();

    } catch (error) {
      Swal.fire('Erreur', error.message, 'error');
    }
  });
});

document.addEventListener('DOMContentLoaded', function () {
  const csrfToken = document.querySelector(
    'meta[name="admins-csrf"]'
  )?.content;

  function escapeCloseHTML(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({
      '&': '&amp;',
      '<': '&lt;',
      '>': '&gt;',
      '"': '&quot;',
      "'": '&#039;'
    })[char]);
  }

  function getLocalDateTime() {
    const now = new Date();
    const offset = now.getTimezoneOffset() * 60000;
    return new Date(now.getTime() - offset)
      .toISOString()
      .slice(0, 16);
  }

  document.addEventListener('click', async function (event) {
    const button = event.target.closest('.close-blackout-btn');

    if (!button) return;

    const blackoutId = button.dataset.id;
    const startDate = button.dataset.start;
    const comment = button.dataset.comment || '';

    const result = await Swal.fire({
      title: 'Clôturer le blackout',
      width: 550,
      html: `
                <div class="admin-close-form">
                    <label>Date et heure de début</label>
                    <input
                        class="swal2-input"
                        type="datetime-local"
                        value="${escapeCloseHTML(startDate)}"
                        disabled
                    >

                    <label>Date et heure de fin</label>
                    <input
                        class="swal2-input"
                        id="adminEndDate"
                        type="datetime-local"
                        min="${escapeCloseHTML(startDate)}"
                        value="${getLocalDateTime()}"
                    >

                    <label>Commentaire</label>
                    <textarea
                        class="swal2-textarea"
                        id="adminCloseComment"
                        maxlength="500"
                        placeholder="Commentaire facultatif..."
                    >${escapeCloseHTML(comment)}</textarea>
                </div>
            `,
      showCancelButton: true,
      confirmButtonText: 'Confirmer la clôture',
      cancelButtonText: 'Annuler',
      confirmButtonColor: '#1D5C63',
      focusConfirm: false,

      preConfirm: () => {
        const endDate = document.getElementById('adminEndDate').value;
        const newComment = document.getElementById('adminCloseComment').value;

        if (!endDate) {
          Swal.showValidationMessage('Veuillez saisir la date de fin.');
          return false;
        }

        if (endDate <= startDate) {
          Swal.showValidationMessage(
            'La date de fin doit être postérieure à la date de début.'
          );
          return false;
        }

        return {
          endDate,
          comment: newComment
        };
      }
    });

    if (!result.isConfirmed) return;

    const formData = new FormData();
    formData.append('csrf_token', csrfToken);
    formData.append('blackout_id', blackoutId);
    formData.append('end_datetime', result.value.endDate);
    formData.append('comment', result.value.comment);

    try {
      const response = await fetch('close_blackout.php', {
        method: 'POST',
        body: formData
      });

      const data = await response.json();

      if (!response.ok || !data.success) {
        throw new Error(data.message || 'Une erreur est survenue.');
      }

      await Swal.fire({
        icon: 'success',
        title: 'Terminé !',
        text: data.message,
        timer: 1500,
        showConfirmButton: false
      });

      window.location.reload();

    } catch (error) {
      Swal.fire('Erreur', error.message, 'error');
    }
  });
});
