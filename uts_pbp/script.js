const cvForm = document.getElementById('cvForm');
const dataTable = document.getElementById('dataTable');

cvForm.addEventListener('submit', function(event) {
    event.preventDefault();

    let namaValue = document.getElementById('nama').value;
    let nimValue = document.getElementById('nim').value;
    let emailValue = document.getElementById('email').value;
    let prodilValue = document.getElementById('jurusan').value;

    if (namaValue === "" || nimValue === "" || emailValue === "" || prodilValue === "") {
        alert("Maaf, semua kolom harus diisi!");
        return; 
    }
    
    if (nimValue.length <= 3) {
        alert("Silahkan isi data anda dengan benar! NIM minimal harus lebih dari 3 karakter.");
        return; 
    }

    let row = dataTable.insertRow();

    let cell1 = row.insertCell(0);
    let cell2 = row.insertCell(1);
    let cell3 = row.insertCell(2);
    let cell4 = row.insertCell(3);

    cell1.innerText = namaValue;
    cell2.innerText = nimValue;
    cell3.innerText = emailValue; 
    cell4.innerText = prodilValue;

    cvForm.reset();

    console.log("Data " + namaValue + " berhasil ditambahkan!");
});