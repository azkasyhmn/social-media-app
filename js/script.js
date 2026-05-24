function switchTab(index) {
    const wrapper = document.getElementById('contentWrapper');
    const indicator = document.querySelector('.tab-indicator');
    const tabs = document.querySelectorAll('.tab-item');

    const xOffset = index * -33.333;
    wrapper.style.transform = `translateX(${xOffset}%)`;

    indicator.style.transform = `translateX(${index * 100}%)`;

    tabs.forEach(tab => tab.classList.remove('active'));
    tabs[index].classList.add('active');
}

function showAuth(type) {
    const wrapper = document.getElementById('formWrapper');
    const title = document.getElementById('auth-title');
    const loginTab = document.getElementById('tab-login');
    const regTab = document.getElementById('tab-register');

    if (type === 'login') {
        wrapper.style.transform = 'translateX(0%)';
        title.innerText = 'Login';
        loginTab.classList.add('active');
        regTab.classList.remove('active');
    } else {
        wrapper.style.transform = 'translateX(-50%)';
        title.innerText = 'Create Account';
        regTab.classList.add('active');
        loginTab.classList.remove('active');
    }
}