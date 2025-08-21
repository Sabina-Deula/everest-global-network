const navItems = document.querySelectorAll('.nav-links a');

navItems.forEach(item => {
  item.addEventListener('click', () => {
    navItems.forEach(link => link.classList.remove('active'));
    item.classList.add('active');
  });
});
