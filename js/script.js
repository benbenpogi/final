
function openBlogModal(id) {
    const el = document.getElementById("blogModal" + id);
    if (el) el.style.display = "flex";
}

let sortLatest = true; 
const toggleBtn = document.getElementById('sortToggle');
const postsGrid = document.getElementById('postsGrid');
const searchBox = document.getElementById('searchBox');

function setToggleUI() {
    if (sortLatest) {
        toggleBtn.classList.add('active');
        toggleBtn.textContent = 'Latest';
    } else {
        toggleBtn.classList.remove('active');
        toggleBtn.textContent = 'Oldest';
    }
}

function sortPosts() {
    const wrappers = Array.from(postsGrid.querySelectorAll('.post-card-wrapper'));
    wrappers.sort((a, b) => {
        const da = Number(a.getAttribute('data-date') || 0);
        const db = Number(b.getAttribute('data-date') || 0);
        return sortLatest ? db - da : da - db;
    });
    wrappers.forEach(w => postsGrid.appendChild(w));
}

toggleBtn.addEventListener('click', () => {
    sortLatest = !sortLatest;
    setToggleUI();
    sortPosts();
    applySearchFilter();
});

function applySearchFilter() {
    const q = searchBox.value.toLowerCase().trim();
    document.querySelectorAll('.post-card-wrapper').forEach(wrapper => {
        const title = (wrapper.querySelector('h5')?.innerText || '').toLowerCase();
        const user = (wrapper.querySelector('.user-info strong')?.innerText || '').toLowerCase();
        const matches = q === '' || title.includes(q) || user.includes(q);
        wrapper.style.display = matches ? '' : 'none';
    });
}

searchBox.addEventListener('input', () => {
    applySearchFilter();
});

function openModal(id) {
    const modal = document.getElementById(id);
    modal.style.display = 'flex';
}
function closeModal(id) {
    document.getElementById(id).style.display = 'none';
}

window.onclick = function(event) {
    const modals = document.querySelectorAll('.posts-modal');
    modals.forEach(modal => {
        if (event.target == modal) modal.style.display='none';
    });
}
function openModal(id) {
    const modal = document.getElementById(id);
    modal.style.display = 'flex';
}
function closeModal(id) {
    document.getElementById(id).style.display = 'none';
}

window.onclick = function(event) {
    const modals = document.querySelectorAll('.posts-modal');
    modals.forEach(modal => {
        if (event.target == modal) modal.style.display='none';
    });
}
function showDelete(){
    document.getElementById("overlay").style.display="block";
    document.getElementById("confirmBox").style.display="block";
}
function hideDelete(){
    document.getElementById("overlay").style.display="none";
    document.getElementById("confirmBox").style.display="none";
}

const deleteInput = document.getElementById('deleteInput');
const deleteBtn = document.getElementById('deleteBtn');

deleteInput.addEventListener('input', function() {
    deleteBtn.disabled = this.value !== 'DELETE';
});

function checkDelete() {
    if (deleteInput.value !== 'DELETE') {
        alert("You must type DELETE to confirm.");
        return false;
    }
    return true;
}

