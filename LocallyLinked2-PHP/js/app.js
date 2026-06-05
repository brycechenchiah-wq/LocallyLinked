// tab switching for the single-page layout
// uses hash in url like #cart or #categories-Cars

(function () {
  const headerTitle = document.querySelector('header h1');
  const tabButtons = document.querySelectorAll('.tab-bar button[data-view]');
  const views = document.querySelectorAll('.app-view');
  const categoryPanels = document.querySelectorAll('.category-items-panel');
  const categoryGrid = document.getElementById('categoryGrid');

  function resetCategoryPanels() {
    categoryPanels.forEach((panel) => {
      panel.hidden = true;
    });
    if (categoryGrid) {
      categoryGrid.hidden = false;
    }
  }

  // show items for a specific category (Cars, Electronics etc)
  function showCategoryItems(categoryName) {
    resetCategoryPanels();
    if (categoryGrid) {
      categoryGrid.hidden = true;
    }
    const panel = document.getElementById('category-items-' + categoryName);
    if (panel) {
      panel.hidden = false;
    }
  }

  function setActiveTab(viewName) {
    tabButtons.forEach((button) => {
      button.classList.toggle('active', button.dataset.view === viewName);
    });
  }

  // main function - shows the right section based on hash
  function showView(hash) {
    const target = hash || 'home';
    let viewId = 'view-' + target;
    let tabName = target;
    let title = 'LocallyLinked';

    views.forEach((view) => view.classList.remove('active'));
    resetCategoryPanels();

    if (target.startsWith('product-')) {
      viewId = 'view-' + target;
      tabName = 'home';
    } else if (target.startsWith('categories-')) {
      viewId = 'view-categories';
      tabName = 'categories';
      showCategoryItems(decodeURIComponent(target.slice('categories-'.length)));
    } else if (target === 'categories') {
      viewId = 'view-categories';
      tabName = 'categories';
    }

    const section = document.getElementById(viewId) || document.getElementById('view-home');
    if (section) {
      section.classList.add('active');
      title = section.dataset.title || title;
    }

    if (headerTitle) {
      headerTitle.textContent = title;
    }

    setActiveTab(tabName);
  }

  function navigate(view) {
    if (!view || view === 'home') {
      if (location.hash) {
        history.pushState(null, '', location.pathname + location.search);
      }
      showView('home');
      return;
    }

    location.hash = view;
  }

  // bottom nav buttons
  tabButtons.forEach((button) => {
    button.addEventListener('click', () => navigate(button.dataset.view));
  });

  // handle links like #cart inside the page
  document.addEventListener('click', (event) => {
    const link = event.target.closest('a[href^="#"]');
    if (!link) {
      return;
    }

    const hash = link.getAttribute('href').slice(1);
    if (!hash) {
      event.preventDefault();
      navigate('home');
      return;
    }

    if (hash.startsWith('categories') || hash.startsWith('product-') || [
      'home',
      'categories',
      'cart',
      'profile',
      'listings',
      'admin',
    ].includes(hash)) {
      event.preventDefault();
      location.hash = hash;
    }
  });

  window.addEventListener('hashchange', () => showView(location.hash.replace('#', '')));
  window.addEventListener('popstate', () => showView(location.hash.replace('#', '')));

  document.addEventListener('DOMContentLoaded', () => {
    showView(location.hash.replace('#', '') || 'home');
  });
})();
