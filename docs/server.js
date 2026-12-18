/* 1. تأثير الخلفية (Particles) */
if (typeof particlesJS !== 'undefined') {
    particlesJS("particles-js", {
        "particles": {
            "number": { "value": 80, "density": { "enable": true, "value_area": 800 } },
            "color": { "value": "#e0b354" },
            "shape": { "type": "circle" },
            "opacity": { "value": 0.5 },
            "size": { "value": 3 },
            "line_linked": { "enable": true, "distance": 150, "color": "#ffffff", "opacity": 0.2, "width": 1 },
            "move": { "enable": true, "speed": 2 }
        }
    });
}

/* 2. الأكشن (تسجيل ودخول) */
document.addEventListener('DOMContentLoaded', () => {
    
    // --- فورم إنشاء الحساب (Sign Up) ---
    const signupForm = document.getElementById('signupForm');
    if (signupForm) {
        signupForm.addEventListener('submit', (e) => {
            e.preventDefault(); 
            const name = document.getElementById('regName').value.trim();
            const grade = document.getElementById('regGrade').value;
            const pass = document.getElementById('regPass').value;
            const confirm = document.getElementById('confirmPass').value;

            if (pass !== confirm) {
                alert("⚠️ الباسورد مش مطابق!");
                return; 
            }

            // تخزين البيانات (الاسم والصف والباسورد بس)
            localStorage.setItem('qobtan_student', JSON.stringify({ name, grade, pass }));

            alert(`✅ تم الحفظ يا ${name}!`);
            window.location.href = "./index.html"; // مسارك المعتمد
        });
    }

    // --- فورم تسجيل الدخول (Sign In) ---
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const inputName = document.getElementById('loginName').value.trim();
            const inputGrade = document.getElementById('loginGrade').value;
            const inputPass = document.getElementById('loginPass').value;

            const user = JSON.parse(localStorage.getItem('qobtan_student'));

            if (user) {
                // المقارنة المباشرة
                if (inputName === user.name && inputGrade === user.grade && inputPass === user.pass) {
                    alert(`  أهلاً بك يا ${user.name}`);
                    window.location.href = "./home.html"; 
                } else {
                    alert("❌ بياناتك غلط! اتأكد من الاسم والصف والباسورد.");
                }
            } else {
                alert("🛑 سجل حساب الأول.");
            }
        });
    }
});
////////////////////
