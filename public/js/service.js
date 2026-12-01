const API_URL = "/api/services";

let currentPage = 1;
let currentSearch = "";

const serviceTable = document.getElementById("serviceTable");
const pagination = document.getElementById("pagination");
const searchInput = document.getElementById("searchService");
const alertMessage = document.getElementById("alertMessage");

const formFields = ["name", "description", "price", "duration_days", "status"];

let serviceModal = null;

document.addEventListener("DOMContentLoaded", function () {
    serviceModal = new bootstrap.Modal(document.getElementById("serviceModal"));

    loadServices();

    let searchTimeout = null;
    searchInput.addEventListener("input", function () {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function () {
            currentSearch = searchInput.value.trim();
            loadServices(1);
        }, 500);
    });
});

function openCreateModal() {
    document.getElementById("serviceForm").reset();
    document.getElementById("serviceId").value = "";
    document.getElementById("modalTitle").textContent = "Tambah Service";

    clearErrors();

    serviceModal.show();
}

async function loadServices(page = 1) {
    currentPage = page;

    serviceTable.textContent = "Loading data...";

    const params = new URLSearchParams({ page: page });

    if (currentSearch) {
        params.set("searchService", currentSearch);
    }

    try {
        const response = await fetch(`${API_URL}?${params}`, {
            headers: { Accept: "application/json" },
        });

        if (!response.ok) {
            throw new Error("Gagal mengambil data Service");
        }

        const result = await response.json();

        const services = result.data.data;
        const paginationData = result.data;

        if (services.length === 0 && currentPage > 1) {
            loadServices(currentPage - 1);
            return;
        }

        renderServices(services, paginationData);
        renderPagination(paginationData);
    } catch (error) {
        serviceTable.textContent = "";
        serviceTable.appendChild(
            createMessageRow(error.message, "text-danger"),
        );
    }
}

function createMessageRow(message, className) {
    const row = document.createElement("tr");
    const cell = document.createElement("td");

    cell.colSpan = 7;
    cell.className = `text-center ${className}`;
    cell.textContent = message;

    row.appendChild(cell);

    return row;
}

function renderServices(services, paginationData) {
    serviceTable.textContent = "";

    if (services.length === 0) {
        serviceTable.appendChild(
            createMessageRow("Data Service tidak ditemukan", ""),
        );
        return;
    }

    services.forEach((service, index) => {
        const row = document.createElement("tr");

        const numberCell = document.createElement("td");
        numberCell.textContent = paginationData.from + index;

        const nameCell = document.createElement("td");
        nameCell.textContent = service.name;

        const descriptionCell = document.createElement("td");
        const description = service.description ?? "";
        descriptionCell.textContent =
            description.length > 60
                ? description.substring(0, 60) + "..."
                : description;

        const priceCell = document.createElement("td");
        priceCell.textContent = Number(service.price).toLocaleString("id-ID", {
            minimumFractionDigits: 2,
        });

        const durationCell = document.createElement("td");
        durationCell.textContent = service.duration_days;

        const statusCell = document.createElement("td");
        statusCell.textContent = service.status;

        const actionCell = document.createElement("td");

        const detailButton = document.createElement("button");
        detailButton.className = "btn btn-sm btn-primary me-1";
        detailButton.textContent = "Detail";
        detailButton.addEventListener("click", () => {
            showService(service.id);
        });

        const editButton = document.createElement("button");
        editButton.className = "btn btn-sm btn-warning me-1";
        editButton.textContent = "Edit";
        editButton.addEventListener("click", () => {
            editService(service.id);
        });

        const deleteButton = document.createElement("button");
        deleteButton.className = "btn btn-sm btn-danger me-1";
        deleteButton.textContent = "Delete";
        deleteButton.addEventListener("click", () => {
            deleteService(service.id);
        });

        actionCell.append(detailButton, editButton, deleteButton);

        row.append(
            numberCell,
            nameCell,
            descriptionCell,
            priceCell,
            durationCell,
            statusCell,
            actionCell,
        );

        serviceTable.appendChild(row);
    });
}

function renderPagination(paginationData) {}

async function showService(id) {
    try {
        const response = await fetch(`${API_URL}/${id}`, {
            headers: { Accept: "application/json" },
        });

        if (!response.ok) {
            throw new Error("Service tidak ditemukan");
        }

        const result = await response.json();
        const service = result.data;

        alert(
            "Service Name : " +
                service.name +
                "\nDescription : " +
                (service.description ?? "-") +
                "\nPrice : " +
                service.price +
                "\nDuration : " +
                service.duration_days +
                " hari" +
                "\nStatus : " +
                service.status,
        );
    } catch (error) {
        showAlert(error.message, "danger");
    }
}

async function saveService() {
    clearErrors();

    const id = document.getElementById("serviceId").value;

    const payload = {
        name: document.getElementById("name").value,
        description: document.getElementById("description").value,
        price: document.getElementById("price").value,
        duration_days: document.getElementById("duration_days").value,
        status: document.getElementById("status").value,
    };

    const method = id ? "PUT" : "POST";
    const url = id ? `${API_URL}/${id}` : API_URL;

    try {
        const response = await fetch(url, {
            method: method,
            headers: {
                Accept: "application/json",
                "Content-Type": "application/json",
            },
            body: JSON.stringify(payload),
        });

        const result = await response.json();

        if (!response.ok) {
            if (response.status === 422) {
                showValidationErrors(result.errors);
                return;
            }
            throw new Error(result.message || "Gagal menyimpan data service");
        }

        serviceModal.hide();

        showAlert(result.message, "success");

        loadServices(currentPage);
    } catch (error) {
        showAlert(error.message, "danger");
    }
}

function clearErrors() {
    formFields.forEach((field) => {
        document.getElementById(field + "Error").textContent = "";
    });
}

function showValidationErrors(errors) {
    Object.keys(errors).forEach((field) => {
        const errorElement = document.getElementById(field + "Error");
        if (errorElement) {
            errorElement.textContent = errors[field][0];
        }
    });
}

function showAlert(message, type) {
    alertMessage.textContent = "";

    const alert = document.createElement("div");

    alert.className = `alert alert-${type}`;
    alert.textContent = message;

    alertMessage.appendChild(alert);
}

async function editService(id) {
    try {
        const response = await fetch(`${API_URL}/${id}`, {
            headers: { Accept: "application/json" },
        });

        if (!response.ok) {
            throw new Error("Gagal mengambil data service");
        }

        const result = await response.json();
        const service = result.data;

        document.getElementById("serviceId").value = service.id;
        document.getElementById("name").value = service.name;
        document.getElementById("description").value =
            service.description ?? "";
        document.getElementById("price").value = service.price;
        document.getElementById("duration_days").value = service.duration_days;
        document.getElementById("status").value = service.status;

        document.getElementById("modalTitle").textContent = "Edit Service";

        clearErrors();

        serviceModal.show();
    } catch (error) {
        showAlert(error.message, "danger");
    }
}

async function deleteService(id) {
    const confirmation = confirm("Apakah anda yakin akan menghapus data ini ?");

    if (!confirmation) {
        return;
    }

    try {
        const response = await fetch(`${API_URL}/${id}`, {
            method: "DELETE",
            headers: { Accept: "application/json" },
        });

        if (!response.ok) {
            const result = await response.json();
            throw new Error(result.message || "Gagal menghapus data service");
        }

        showAlert("Service berhasil dihapus", "success");

        loadServices(currentPage);
    } catch (error) {
        showAlert(error.message, "danger");
    }
}
