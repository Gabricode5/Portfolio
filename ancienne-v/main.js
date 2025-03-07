document.getElementById('themeToggle').addEventListener('click', function() {
    const body = document.body;

    // Si le thème actuel est light, le passer en dark et vice versa
    if (body.classList.contains('light-theme')) {
        body.classList.remove('light-theme');
        body.classList.add('dark-theme');
    } else {
        body.classList.remove('dark-theme');
        body.classList.add('light-theme');
    }
});