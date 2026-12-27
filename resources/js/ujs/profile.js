let displaySideboard = false;

document.addEventListener('DOMContentLoaded', () => {
  const profile = document.querySelector('.profile');
  const sideboard = document.querySelector('.sideboard');

  if (!profile || !sideboard) {
    // optional: console.debug('profile.js: .profile or .sideboard not found');
    return;
  }

  profile.addEventListener('click', () => {
    displaySideboard = !displaySideboard;
    sideboard.style.display = displaySideboard ? 'flex' : 'none';
  });
});
