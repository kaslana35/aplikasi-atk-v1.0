/*
 * Minimal jQuery gritter plugin.
 * Menggantikan file tema yang hilang agar notifikasi stok tetap berfungsi
 * tanpa menghasilkan 404.
 */
(function ($) {
    if (!$.gritter) {
        $.gritter = {
            add: function (opts) {
                opts = opts || {};
                var $wrapper = $('#gritter-wrapper');
                if (!$wrapper.length) {
                    $wrapper = $('<div id="gritter-wrapper"></div>').appendTo('body');
                }
                var $item = $('<div class="gritter-item-wrapper"></div>');
                var html = '<div class="gritter-item">';
                if (opts.image) {
                    html += '<img src="' + opts.image + '" class="gritter-image" alt="" />';
                }
                html += '<div class="gritter-with' + (opts.image ? '' : 'out') + 'image">';
                html += '<h4>' + (opts.title || '') + '</h4>';
                html += '<p>' + (opts.text || '') + '</p>';
                html += '</div><div class="gritter-clear"></div></div>';
                $item.html(html).addClass(opts.class_name || '');
                $wrapper.append($item);
                if (!opts.sticky) {
                    window.setTimeout(function () {
                        $item.fadeOut(300, function () { $item.remove(); });
                    }, opts.time || 4000);
                }
                return $item;
            },
            remove: function (id) {
                $(id).fadeOut(300, function () { $(this).remove(); });
            },
            removeAll: function () {
                $('#gritter-wrapper').empty();
            }
        };
    }
})(jQuery);
