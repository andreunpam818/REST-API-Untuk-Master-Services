const API_URL = '/api/customers';
const REGION_API = 'https://wilayah-id-api.dhanypedia.com/api/v1';

let currentPage = 1;
let currentSearch = '';

const customerTable = document.getElementById("customerTable");
const pagination = document.getElementById("pagination");
const searchInput = document.getElementById("searchCustomer");
const alertMessage = document.getElementById("alertMessage");

const provinceSelect = document.getElementById("province");
const regencySelect = document.getElementById("regency");
const districtSelect = document.getElementById("district");

const provinceName = document.getElementById("province_name");
const regencyName = document.getElementById("regency_name");
const districtName = document.getElementById("district_name");


let customerModal = null;

document.addEventListener('DOMContentLoaded', function(){
    customerModal = new bootstrap.Modal(
        document.getElementById('customerModal')
    );

    loadCustomers();
    loadProvinces();
});

let searchTimeout;

searchInput.addEventListener("input", function(){
    clearTimeout(searchTimeout);

    searchTimeout = setTimeout(() => {
        currentSearch = this.value;
        loadCustomers(1);
    }, 500);
});

function openCreateModal(){
    document.getElementById("customerForm").reset();
    document.getElementById("customerId").value = '';

    document.getElementById('modalTitle').textContent = 'Tambah Customer';

    clearErrors();

    customerModal.show();
}

async function loadCustomers(page = 1){
    currentPage = page;

    customerTable.textContent = 'Loading data...';

    const params = new URLSearchParams({
        page:currentPage,
        searchCustomer:currentSearch
    });

    try{
        const response = await fetch(`${API_URL}?${params}`);

        if(!response.ok){
            throw new Error("Gagal mengambil data Customer");
        }

        const result = await response.json();

        const customers = result.data.data;
        const paginationData = result.data;

        renderCustomers(customers, paginationData);
        renderPagination(paginationData);

    } catch (error){
        customerTable.textContent = '';

        const row = document.createElement('tr');
        const column = document.createElement('td');

        column.colSpan = 5;
        column.className = 'text-center text-danger';
        column.textContent = error.message;

        row.appendChild(column);
        customerTable.appendChild(row);
    }
}

function renderCustomers(customers, paginationData){
    customerTable.textContent = '';

    if(customers.length === 0){
        const row = document.createElement('tr');
        const cell = document.createElement('td');

        cell.colSpan = 5;
        cell.className = 'text-center';
        cell.textContent = 'Data Customer tidak ditemukan';

        row.appendChild(cell);
        customerTable.appendChild(row);

        return;
    }

    customers.forEach((customer, index) => {
        const row = document.createElement('tr');

        const number = index + 1;

        const numberCell = document.createElement('td');
        numberCell.textContent = number;

        const nameCell = document.createElement('td');
        nameCell.textContent = customer.name;

        const emailCell = document.createElement('td');
        emailCell.textContent = customer.email;

        const cityCell = document.createElement('td');
        cityCell.textContent = customer.city;

        const actionCell = document.createElement('td');

        const detailButton = document.createElement('button');
        detailButton.className = 'btn btn-sm btn-primary me-1';
        detailButton.textContent = 'Detail';
        detailButton.addEventListener('click', () => {
            showCustomer(customer.id);
        });

        actionCell.appendChild(detailButton);

        const editButton = document.createElement('button');
        editButton.className = 'btn btn-sm btn-primary me-1';
        editButton.textContent = 'Edit';
        editButton.addEventListener('click', () => {
            editCustomer(customer.id);
        });

        actionCell.appendChild(editButton);

        const deleteButton = document.createElement('button');
        deleteButton.className = 'btn btn-sm btn-primary me-1';
        deleteButton.textContent = 'Delete';
        deleteButton.addEventListener('click', () => {
            deleteCustomer(customer.id);
        });

        actionCell.appendChild(deleteButton);

        row.append(
            numberCell,
            nameCell,
            emailCell,
            cityCell,
            actionCell
        );

        customerTable.appendChild(row);
    });
}

function renderPagination(paginationData){

}

async function showCustomer(id){
    try{
        const response = await fetch(`${API_URL}/${id}`);

        if(!response.ok){
            throw new Error("Customer tidak ditemukan");
        }

        const result = await response.json();

        const customer = result.data;

        alert(
            'Customer Name: ' + customer.name +
            '\nEmail: ' + customer.email + 
            '\nCity' + customer.city
        );

    } catch (error){
        showAlert(error.message, 'danger');
    }
}

async function saveCustomer(){
    clearErrors();

    const id = document.getElementById('customerId').value;

    const payload = {
        name: document.getElementById("name").value,
        email: document.getElementById("email").value,
        city: document.getElementById("city").value,
    }

    const method = id ? 'PATCH' : 'POST';

    const url = id ? `${API_URL}/${id}` : API_URL;

    try{

        const response = await fetch(url, {
            method: method,
            headers:{
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(payload)
        });

        const result = await response.json();

        if(!response.ok){
            if(response.status === 422){
                showValidationErrors(result.errors);
                return;
            }

            throw new Error(result.message || 'Gagal menyimpang data customer');
        }

        customerModal.hide();

        showAlert(result.message, 'success');

        loadCustomers(currentPage);

    } catch (error) {
        showAlert(error.message, 'danger');
    }   
}

function clearErrors(){
    document.getElementById("nameError").textContent = '';
    document.getElementById("emailError").textContent = '';
    document.getElementById("cityError").textContent = '';
}

function showValidationErrors(errors){
    Object.keys(errors).forEach(field => {
        const errorElement = document.getElementById(field + 'Error');

            if(errorElement){
            errorElement.textContent = errors[field][0];
        }
    });
}

function showAlert(message, type){
    alertMessage.textContent = '';

    const alert = document.createElement('div');

    alert.className = `alert alert-${type}`;
    alert.textContent = message;

    alertMessage.appendChild(alert);
}

async function editCustomer(id){
    try{
        const response = await fetch(`${API_URL}/${id}`);

        if(!response.ok){
            throw new Error("Gagal mengambil data customer");
        }

        const result = await response.json();

        const customer = result.data; 

        document.getElementById("customerId").value = customer.id;
        document.getElementById("name").value = customer.name;
        document.getElementById("email").value = customer.email;
        document.getElementById("city").value = customer.city;

        document.getElementById("modalTitle").textContent = "Edit Customer";

        clearErrors();

        customerModal.show();

    } catch (error){
        showAlert(error.message, 'danger');
    }
}

async function deleteCustomer(id){
    const confirmation = confirm('Apakah Anda yakin akan menghapus data ini?');

    if(!confirmation){
        return;
    }

    try{
        const response = await fetch(`${API_URL}/${id}`, {
           method: 'DELETE',
           headers: {
            'Accept':'application/json'
           } 
        });

        if(!response.ok){
            throw Error("Gagal menghapus data customer");
        }

        showAlert('Customer berhasil dihapus', 'success');
        loadCustomers(currentPage);

    }catch(error){
        showAlert(error.message, 'danger');
    }
}

async function fetchRegions(endpoint){
    const response = await fetch(
        `${REGION_API}${endpoint}`,
        {
            method: 'GET',
            headers: {
                'Accept': 'application/json'
            }
        }
    );

    if(!response.ok){
        throw new Error(`HTTP Error: ${response.status}`);
    }

    const result = await response.json();

    if(!Array.isArray(result.data)){
        throw new Error('Gagal mengambil data wilayah');
    }

    return result.data;
}

function populateDropdown(select, data, placeholder){
    select.innerHTML = '';

    const defaultOption = document.createElement('option');

    defaultOption.value = '';
    defaultOption.textContent = placeholder;

    select.appendChild(defaultOption);

    data.forEach(item => {
        const option = document.createElement('option');

        const codeKey = Object.keys(item).find(key => key.startsWith('kode_'));
        const nameKey = Object.keys(item).find(key => key.startsWith('nama_'));

        option.value = item[codeKey];
        option.textContent = item[nameKey];

        select.appendChild(option);
    });

    select.disabled = false;
}

function resetDropdown(select, placeholder){
    select.innerHTML = `<option value="">${placeholder}</option>`;
    
    select.disabled = true;
}

function getSelectedName(select){
    return select.selectedOptions[0]?.textContent || '';
}

async function loadProvinces(){
    try{
        provinceSelect.disabled = true;

        const provinces = await fetchRegions(
            '/regions/provinces'
        );

        populateDropdown(
            provinceSelect,
            provinces,
            'Pilih Provinsi'
        );


    }catch(error){
        console.error(error);

        provinceSelect.innerHTML = '<option value="">Gagal memuat provinsi</option>';
    }
}

provinceSelect.addEventListener('change', async function(){
    const provinceCode = this.value;

    provinceName.value = getSelectedName(this);

    resetDropdown(regencySelect, 'Pilih kabupaten/kota');
    resetDropdown(districtSelect, 'Pilih kecamatan');

    regencyName.value = '';
    districtName.value = '';

    if(!provinceCode) return;

    try{
        const regencies = await fetchRegions(
            `/regions/regencies?province_code=${encodeURIComponent(provinceCode)}`
        );

        populateDropdown(
            regencySelect,
            regencies,
            'Pilih kabupaten/kota'
        );
    }catch(error){
        console.error(error);
        alert("Gagal memuat kabupaten/kota");
    }
});

regencySelect.addEventListener('change', async function(){
    const regencyCode = this.value;

    regencyName.value = getSelectedName(this);

    resetDropdown(districtSelect, 'Pilih kecamatan');

    districtName.value = '';

    if(!regencyCode) return;

    try{
        const districts = await fetchRegions(
            `/regions/districts?regency_code=${encodeURIComponent(regencyCode)}`
        );

        populateDropdown(
            districtSelect,
            districts,
            'Pilih kecamatan'
        );
    }catch(error){
        console.error(error);
        alert("Gagal memuat kecamatan");
    }
});

districtSelect.addEventListener('change', function(){
    districtName.value = getSelectedName(this);
});