document.addEventListener("DOMContentLoaded", function () {
    
    // ১. অ্যালার্ট মেসেজ ৫ সেকেন্ড পর অটোমেটিক হাইড করার জন্য
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.5s ease';
            setTimeout(function () {
                alert.remove();
            }, 500);
        }, 5000); // ৫০০০ মিলিসেকেন্ড = ৫ সেকেন্ড
    });

    // ২. রেজিস্ট্রেশন ফর্মে পাসওয়ার্ড স্ট্রেন্থ এবং মোবাইল নম্বর ভ্যালিডেশন
    const registerForm = document.querySelector('form[action="register.php"]');
    if (registerForm) {
        registerForm.addEventListener('submit', function (e) {
            const phoneInput = document.querySelector('input[name="phone"]');
            const passwordInput = document.querySelector('input[name="password"]');
            
            // মোবাইল নম্বর ১১ ডিজিটের কিনা চেক (বাংলাদেশি স্ট্যান্ডার্ড)
            const phoneValue = phoneInput.value.trim();
            if (phoneValue.length < 11 || isNaN(phoneValue)) {
                e.preventDefault();
                alert('অনুগ্রহ করে একটি সঠিক ১১ ডিজিটের মোবাইল নম্বর দিন।');
                phoneInput.focus();
                return false;
            }

            // পাসওয়ার্ড কমপক্ষে ৬ ক্যারেক্টার কিনা চেক
            if (passwordInput.value.length < 6) {
                e.preventDefault();
                alert('নিরাপত্তার জন্য পাসওয়ার্ড কমপক্ষে ৬ অক্ষরের হতে হবে।');
                passwordInput.focus();
                return false;
            }
        });
    }

    // ৩. ডিলিট কনফার্মেশন পপআপ (অ্যাডমিন প্যানেল বা টেবিল ড্রপ করার জন্য)
    const deleteButtons = document.querySelectorAll('.btn-delete, .btn-drop');
    deleteButtons.forEach(function (button) {
        button.addEventListener('click', function (e) {
            if (!confirm('আপনি কি নিশ্চিত যে এটি ডিলিট করতে চান? এই কাজটি আর ফিরিয়ে আনা যাবে না।')) {
                e.preventDefault();
            }
        });
    });
});