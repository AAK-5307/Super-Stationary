const saveBtn = document.getElementById('savePreferencesBtn');
const statusMsg = document.getElementById('saveMessage');

saveBtn.addEventListener('click', () => {
  statusMsg.textContent = 'Preferences updated successfully!';
  statusMsg.style.opacity = '1';

  // Fade out message after 3 seconds
  setTimeout(() => {
    statusMsg.style.opacity = '0';
  }, 3000);
});