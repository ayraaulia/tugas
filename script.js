const btnSimpan = document.getElementById("btnSimpan");

btnSimpan.addEventListener("click", function (e) {
  const nama = document.getElementById("inputNama").value.trim();
  const menu = document.getElementById("inputMenu").value;
  const jumlah = document.getElementById("inputJumlah").value;

  if (nama === "" || menu === "" || jumlah === "") {
    alert("Semua field harus diisi!");
    e.preventDefault();
  }
});

document.getElementById("btnTema").onclick = function () {
  document.body.classList.toggle("dark");
};