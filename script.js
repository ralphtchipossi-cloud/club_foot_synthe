document.querySelectorAll('.btn-inscription').forEach(button => {
    button.addEventListener('click', function() {
        const categorie = this.dataset.categorie;
        const pseudo = prompt(`Inscription au tournoi ${categorie}\nEntrez votre nom :`);
        
        if (pseudo) {
            alert(`Merci ${pseudo} ! Vous êtes inscrit au tournoi ${categorie}.`);
        }
    });
});

const sections = document.querySelectorAll('section');
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, {threshold: 0.1});

sections.forEach(section => {
    section.style.opacity = '0';
    section.style.transform = 'translateY(20px)';
    section.style.transition = 'all 0.5s ease-out';
    observer.observe(section);
});