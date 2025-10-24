function deleteCompany(id) {
  if (!confirm("Bu firmayı silmek istediğinizden emin misiniz?")) return;

  // AJAX ile deleteCompany.php dosyasını çağırıyoruz
  fetch('deleteCompany.php?id=' + id)
    .then(response => response.text())
    .then(data => {
      if (data.trim() === 'success') {
        alert("Firma başarıyla silindi!");
        location.reload(); // sayfayı yenile
      } else {
        alert("Silme hatası: " + data);
      }
    })
    .catch(err => {
      alert("Sunucu hatası: " + err);
    });
}