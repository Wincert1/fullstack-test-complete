(function ($) {
  'use strict';

  // =====================
  // DOM CACHE
  // =====================
  const DOM = {
    form: $('#commentForm'),
    submitBtn: $('#submitBtn'),
    spinner: $('#submitSpinner'),
    successMessage: $('#successMessage'),
    container: $('#commentsContainer'),
    pagination: $('#pagination'),
    paginationWrapper: $('#paginationWrapper'),
    sortSelect: $('#sortSelect'),
    email: $('#email'),
  };

  // =====================
  // VALIDATION
  // =====================
  const schema = {
    authorName: {
      selector: '#authorName',
      rules: [
        {
          test: v => !!v.trim(),
          message: 'Введите имя'
        }
      ]
    },
    email: {
      selector: '#email',
      rules: [
        {
          test: v => !!v.trim(),
          message: 'Введите email'
        },
        {
          test: v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v),
          message: 'Некорректный email'
        }
      ]
    },
    content: {
      selector: '#content',
      rules: [
        {
          test: v => !!v.trim(),
          message: 'Введите комментарий'
        }
      ]
    }
  };

  const Validator = {
    validateField(fieldConfig) {
      const $el = $(fieldConfig.selector);
      const value = $el.val();

      for (let rule of fieldConfig.rules) {
        if (!rule.test(value)) {
          return rule.message;
        }
      }

      return null;
    },

    validateForm() {
      let isValid = true;
      UI.clearErrors();

      Object.values(schema).forEach(field => {
        const error = this.validateField(field);

        if (error) {
          const $el = $(field.selector);
          $el.closest('.form-group').addClass('has-error');
          $(`${field.selector}Error`).text(error);
          isValid = false;
        }
      });

      return isValid;
    }
  };

  // =====================
  // API LAYER
  // =====================
  const Api = {
    request({ url, method = 'GET', data = {}, headers = {} }) {
      return $.ajax({ url, method, data, headers, dataType: 'json' });
    },

    getComments(params) {
      return this.request({ url: '/api/comments', data: params });
    },

    createComment(data) {
      return this.request({ url: '/api/comments', method: 'POST', data });
    },

    deleteComment(id, csrfToken) {
      return this.request({
        url: `/api/comments/${id}`,
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': csrfToken }
      });
    }
  };

  // =====================
  // UI LAYER
  // =====================
  const UI = {

    showError(message) {
      alert(message);
    },

    clearErrors() {
      $('.form-group').removeClass('has-error');
      $('.error-tooltip').text('');
    },

    formatDate(dateStr) {
      const date = new Date(dateStr);
      return date.toLocaleDateString('ru-RU', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
      });
    },

    escape(text) {
      const div = document.createElement('div');
      div.textContent = text;
      return div.innerHTML;
    },

    renderComment(comment) {
      return `
        <div class="col-md-4 mb-4">
          <div class="card comment-card h-100" data-id="${this.escape(comment.id)}">
            <div class="card-body">
              <button class="delete-btn btn btn-sm btn-danger" data-id="${this.escape(comment.id)}"><span aria-hidden="true">&times;</span></button>
              <div class="d-flex justify-content-between align-items-start  mb-3 pb-2 border-bottom">
                <div class="d-flex align-items-center">
                  <div class="avatar mr-2">
                      <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-secondary">
                          <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                          <circle cx="12" cy="7" r="4"></circle>
                      </svg>
                  </div>
                  <div>
                    <h6 class="card-title mb-1">${this.escape(comment.author_name)}</h6>
                    <small class="text-muted">${this.escape(comment.email)}</small>
                  </div>
                </div>
              </div>
              <p class="card-text">${this.escape(comment.content).replace(/\n/g, '<br>')}</p>
              <small class="date text-muted">${this.formatDate(comment.created_at)}</small>
            </div>
          </div>
        </div>
      `;
    },

    renderComments(comments) {
      if (!comments.length) {
        DOM.container.html('<div class="alert alert-info">Нет комментариев</div>');
        return;
      }

      const html = comments.map(c => this.renderComment(c)).join('');
      DOM.container.html(html);
    },

    renderPagination(totalPages, currentPage, total) {
      if (totalPages <= 1) {
        DOM.paginationWrapper.hide();
        return;
      }

      DOM.paginationWrapper.show();

      let html = '';
      for (let i = 1; i <= totalPages; i++) {
        html += `
          <li class="page-item ${i === currentPage ? 'active' : ''}">
            <a href="#" class="page-link page-num" data-page="${i}">${i}</a>
          </li>
        `;
      }

      DOM.pagination.html(html);
      $('.pagination-info').text(`Всего: ${total}`);
    }
  };

  // =====================
  // APP
  // =====================
  const App = {
    state: {
      page: 1,
      sortBy: 'created_at',
      sortDir: 'desc',
      csrfToken: ''
    },

    init() {
      this.state.page = DOM.container.data('page') || 1;
      this.state.csrfToken = $('#csrfToken').val();
      this.bindEvents();
      // this.loadComments();
    },

    bindEvents() {
      DOM.form.on('submit', this.handleSubmit.bind(this));
      DOM.sortSelect.on('change', this.handleSort.bind(this));

      // live validation
      Object.values(schema).forEach(field => {
        $(field.selector).on('blur input', () => {
          const error = Validator.validateField(field);
          const $el = $(field.selector);

          if (error) {
            $el.closest('.form-group').addClass('has-error');
            $(`${field.selector}Error`).text(error);
          } else {
            $el.closest('.form-group').removeClass('has-error');
            $(`${field.selector}Error`).text('');
          }
        });
      });

      $(document).on('click', '.delete-btn', this.handleDelete.bind(this));
      $(document).on('click', '.page-num', this.handlePage.bind(this));
    },

    handleSubmit(e) {
      e.preventDefault();

      if (!Validator.validateForm()) return;

      DOM.submitBtn.prop('disabled', true);
      DOM.spinner.removeClass('d-none');

      Api.createComment(DOM.form.serialize())
        .done(res => {
          if (res.success) {
            if (res.message) {
              DOM.successMessage.text(res.message).slideDown();
              
              setTimeout(() => {
                DOM.successMessage.slideUp();
              }, 5000);
            }
            DOM.form[0].reset();
            this.loadComments();
          } else {
            UI.showError('Ошибка валидации с сервера');
          }
        })
        .fail(() => UI.showError('Ошибка отправки'))
        .always(() => {
          DOM.submitBtn.prop('disabled', false);
          DOM.spinner.addClass('d-none');
        });
    },

    handleDelete(e) {
      const id = $(e.currentTarget).data('id');

      if (!confirm('Удалить?')) return;


      Api.deleteComment(id, this.state.csrfToken)
        .done(() => this.loadComments())
        .fail(() => UI.showError('Ошибка удаления'));
    },

    handleSort(e) {
      const $opt = $(e.target).find(':selected');

      this.state.sortBy = $opt.data('sort');
      this.state.sortDir = $opt.data('dir');
      this.state.page = 1;

      this.loadComments();
    },

    handlePage(e) {
      e.preventDefault();
      const page = $(e.currentTarget).data('page');

      if (page === this.state.page) return;

      this.state.page = page;
      this.loadComments();
    },

    loadComments() {
      Api.getComments({
        page: this.state.page,
        sort_by: this.state.sortBy,
        sort_dir: this.state.sortDir
      })
        .done(res => {
          if (!res.success) return;

          UI.renderComments(res.comments);
          UI.renderPagination(res.totalPages, res.currentPage, res.total);
        })
        .fail(() => UI.showError('Ошибка загрузки'));
    }
  };

  $(document).ready(() => App.init());
})(jQuery);
