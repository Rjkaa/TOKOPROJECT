$(document).ready(function() {
    $('#idNama').on('input', function() {
        var teks = $('#idNama').val();
        $('#idHasil').text(teks);
    });
});
$(document).ready(function() {
    $('#idAlamat').on('input', function() {
        var teks = $('#idAlamat').val();
        $('#hasilalamat').text(teks);
    });
});
$(document).ready(function() {
    $('#idHp').on('input', function() {
        var teks = $('#idHp').val();
        $('#hasilhp').text(teks);
    });
});