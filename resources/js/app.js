
import $ from 'jquery';

window.$ = window.jQuery = $;

// منع تكرار المؤقت
let searchTimer = null;

// تنفيذ طلب AJAX
function loadUsers(url, updateHistory = true) {

    const $content = $('#users-content');
    const $loading = $('#users-loading');
    const $error = $('#users-ajax-error');

    // إظهار التحميل وإخفاء الخطأ السابق
    $loading.removeClass('hidden');
    $error.addClass('hidden');

    $.ajax({
        url: url,
        method: 'GET',
        dataType: 'html',

        success: function (response) {

            // تحديث الجدول والفلاتر
            $content.html(response);

            // تحديث رابط الصفحة دون إعادة تحميلها
            if (updateHistory) {
                window.history.pushState({}, '', url);
            }

        },

        error: function () {

            // إظهار رسالة الخطأ
            $error.removeClass('hidden');

        },

        complete: function () {

            // إخفاء مؤشر التحميل
            $loading.addClass('hidden');

        }
    });
}


// البحث عند الضغط على زر البحث
$(document).on('submit', '#users-search-form', function (e) {

    e.preventDefault();

    const url = $(this).attr('action') + '?' + $(this).serialize();

    loadUsers(url);

});


// البحث التلقائي أثناء الكتابة
$(document).on('input', '#users-search-form input[name="search"]', function () {

    clearTimeout(searchTimer);

    searchTimer = setTimeout(function () {

        $('#users-search-form').trigger('submit');

    }, 500);

});


// تحديث النتائج عند تغيير أي فلتر
$(document).on('change', '#users-search-form select', function () {

    $('#users-search-form').trigger('submit');

});


// زر مسح البحث والفلاتر
$(document).on('click', '#users-reset-button', function (e) {

    e.preventDefault();

    const url = $(this).attr('href');

    loadUsers(url);

});


// التنقل بين صفحات النتائج باستخدام AJAX
$(document).on('click', '#users-content nav[role="navigation"] a', function (e) {

    e.preventDefault();

    const url = $(this).attr('href');

    loadUsers(url);

});


// التعامل مع أزرار الرجوع والتقدم في المتصفح
window.addEventListener('popstate', function () {

    loadUsers(window.location.href, false);

});

// التحكم بالقائمة الجانبية على الهاتف
$(document).on('click', '#sidebar-toggle', function () {

    const $sidebar = $('#app-sidebar');
    const $overlay = $('#sidebar-overlay');

    const isOpen = !$sidebar.hasClass('translate-x-full');

    if (isOpen) {
        $sidebar.addClass('translate-x-full');
        $overlay.addClass('hidden');
        $(this).attr('aria-expanded', 'false');
    } else {
        $sidebar.removeClass('translate-x-full');
        $overlay.removeClass('hidden');
        $(this).attr('aria-expanded', 'true');
    }

});

// إغلاق القائمة عند الضغط على الخلفية
$(document).on('click', '#sidebar-overlay', function () {

    $('#app-sidebar').addClass('translate-x-full');
    $(this).addClass('hidden');
    $('#sidebar-toggle').attr('aria-expanded', 'false');

});

// إغلاق القائمة بعد اختيار رابط على الهاتف
$(document).on('click', '#app-sidebar a', function () {

    if (window.innerWidth < 768) {
        $('#app-sidebar').addClass('translate-x-full');
        $('#sidebar-overlay').addClass('hidden');
        $('#sidebar-toggle').attr('aria-expanded', 'false');
    }

});
