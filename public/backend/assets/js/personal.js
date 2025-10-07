$(function() {
    $(document).on("change", ".mine_change_check", function () {
        if ($(this).is(':checked')) {
            value = 1;
        } else {
            value = 0;
        }
        let table = $(this).data('table');
        let col = $(this).data('col');
        let id = $(this).data('id');

        $.post('/'+window.translations.ADM_CONTROLLER+'/checkbox/', {table: table, col : col, id: id, value: value}, function (data) {
            try {
                let response = JSON.parse(data);
                if (response.status === 200) {
                } else {
                    throw new Error('status 500');
                }
            } catch (e) {
                console.log(e);
            }
        });
    });

    $('.mine_delete_col').on('click', function (event) {
        event.preventDefault();
        let self = $(this);
        if (confirm('Ești sigur?')) {
            let id = self.attr('data-id');
            let table = self.attr('data-table');
            let col = self.attr('data-col');
            $.post('/'+window.translations.ADM_CONTROLLER+'/col/', {table: table, id: id, col:col}, function (data) {
                let response = JSON.parse(data);
                try {
                    if (response.status === 200) {
                        self.parent().remove();
                    } else {
                        throw new Error('status 500');
                    }
                } catch (e) {
                    console.log(e);
                }
            })
        }
    });
});
