(function () {
  "use strict";

  const sidebar = document.getElementById("sidebar");
  const modalBackdrop = document.getElementById("modalBackdrop");
  const priceModalBackdrop = document.getElementById("priceModalBackdrop");
  const recordType = document.getElementById("recordType");
  const form = document.getElementById("recordForm");
  const toast = document.getElementById("toast");
  const authScreen = document.getElementById("authScreen");
  const authPanel = document.querySelector(".auth-panel");
  const dashboard = document.getElementById("dashboardApp");
  const landing = document.getElementById("landingScreen");
  const accountStorageKey = "agrohub.accounts.v1";
  const recordStorageKey = "agrohub.records.v1";
  const harvestEditStorageKey = "agrohub.harvest-edits.v1";
  const ktpDocuments = new Map();
  let toastTimer;
  let selectedRole = "petani";
  let editingHarvestRow = null;
  let selectedKtpFile = null;
  let selectedKtpUrl = null;
  let reviewingAidId = null;
  let currentUser = null;
  let remoteDatabaseData = [];
  let remoteAidApplications = null;
  let dashboardSalesRecords = [];
  const priceAmountField = document.getElementById("priceAmount");
  if (priceAmountField) priceAmountField.step = "1";
  const homeHeroSlides = Array.from(document.querySelectorAll("#homeHero .hero-slide"));
  const homeHeroIndicators = Array.from(document.querySelectorAll("#homeHero .hero-slide-indicators span"));
  let activeHeroSlide = 0;
  const welcomeDialog = document.getElementById("welcomeDialog");

  welcomeDialog.addEventListener("close", function () {
    sessionStorage.setItem("agrohub.welcome-seen", "1");
  });
  document.getElementById("welcomeDialogClose").addEventListener("click", function () {
    welcomeDialog.close();
  });
  if (!sessionStorage.getItem("agrohub.welcome-seen")) welcomeDialog.showModal();

  if (homeHeroSlides.length > 1 && !window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
    window.setInterval(function () {
      homeHeroSlides[activeHeroSlide].classList.remove("is-active");
      homeHeroIndicators[activeHeroSlide].classList.remove("is-active");
      activeHeroSlide = (activeHeroSlide + 1) % homeHeroSlides.length;
      homeHeroSlides[activeHeroSlide].classList.add("is-active");
      homeHeroIndicators[activeHeroSlide].classList.add("is-active");
    }, 5000);
  }

  function showToast(message) {
    toast.textContent = message;
    toast.classList.add("show");
    window.clearTimeout(toastTimer);
    toastTimer = window.setTimeout(function () { toast.classList.remove("show"); }, 2800);
  }

  function getAidApplications() {
    return remoteAidApplications || [];
  }

  async function loadAidApplicationsFromDatabase() {
    if (!currentUser) {
      remoteAidApplications = [];
      renderAidApplications();
      return;
    }

    remoteAidApplications = [];
    try {
      const response = await fetch("/pengajuan-pupuk", { headers: { Accept: "application/json" }, credentials: "same-origin" });
      const result = await response.json();
      if (!response.ok || result.status !== "success") throw new Error(result.message || "Data pengajuan tidak dapat dimuat.");
      remoteAidApplications = (result.data || []).map(function (item) { return { id: "BANTUAN-" + item.id_pengajuan, idPetani: item.id_petani, idProduk: item.id_produk, date: item.tanggal_pengajuan, name: item.nama_petani || currentUser.name || "Pemohon", email: currentUser.role === "petani" ? currentUser.email : "", city: "", crop: item.komoditas_tanam, fertilizer: item.nama_produk || "Produk", quantity: item.jumlah_diajukan, landSize: item.luas_lahan, reason: item.alasan, status: item.status === "Menunggu" ? "Menunggu konfirmasi" : (item.status || "Menunggu konfirmasi"), adminNote: item.catatan_admin || "" }; });
      renderAidApplications();
    } catch (error) { console.error("Gagal memuat pengajuan database", error); }
  }

  function statusClass(status) {
    if (status === "Disetujui") return "good";
    if (status === "Ditolak") return "info";
    return "pending";
  }

  function renderAidApplications() {
    const adminView = Boolean(currentUser && currentUser.role === "admin");
    const farmerView = Boolean(currentUser && currentUser.role === "petani");
    const applications = getAidApplications();
    const adminPanel = document.getElementById("adminApplicationsPanel");
    const farmerForm = document.getElementById("freeFertilizerForm");
    const guestNotice = document.getElementById("fertilizerGuestNotice");
    const myApplications = document.getElementById("myAidApplications");

    adminPanel.hidden = !adminView;
    farmerForm.hidden = !farmerView;
    guestNotice.hidden = Boolean(currentUser);
    myApplications.hidden = !farmerView;

    if (farmerView) {
      document.getElementById("aidName").value = currentUser.name;
      const mine = applications.filter(function (application) { return application.email === currentUser.email; });
      const list = document.getElementById("myAidApplicationList");
      list.replaceChildren();
      if (mine.length === 0) {
        const note = document.createElement("p");
        note.className = "empty-note";
        note.textContent = "Belum ada permohonan. Lengkapi formulir untuk mulai mengajukan.";
        list.appendChild(note);
      }
      mine.slice().reverse().forEach(function (application) {
        const item = document.createElement("div");
        item.className = "aid-application-item";
        const description = document.createElement("div");
        const name = document.createElement("strong");
        name.textContent = application.fertilizer + " · " + application.quantity + " paket";
        const info = document.createElement("small");
        info.textContent = application.date + " · " + (application.adminNote || "Menunggu pemeriksaan admin");
        description.append(name, info);
        const status = document.createElement("span");
        status.className = "status " + statusClass(application.status);
        status.textContent = application.status;
        item.append(description, status);
        list.appendChild(item);
      });
    }

    const adminRows = document.getElementById("aidAdminRows");
    adminRows.replaceChildren();
    const pendingCount = applications.filter(function (application) { return application.status === "Menunggu konfirmasi"; }).length;
    document.getElementById("aidPendingCount").textContent = pendingCount + " menunggu";
    document.getElementById("aidAdminEmpty").hidden = applications.length > 0;
    if (!adminView) return;

    applications.slice().reverse().forEach(function (application) {
      const row = document.createElement("tr");
      const values = [
        application.date,
        application.name + " · " + application.phone,
        application.city + " · " + application.crop,
        (application.member === "Ya" ? "Anggota" : "Non-anggota") + " · " + application.landSize + " ha",
        application.fertilizer + " · " + application.quantity + " paket"
      ];
      values.forEach(function (value, index) {
        const cell = document.createElement("td");
        if (index === 1) {
          const strong = document.createElement("strong");
          strong.textContent = application.name;
          const phone = document.createElement("small");
          phone.textContent = application.phone;
          cell.append(strong, phone);
        } else {
          cell.textContent = value;
        }
        row.appendChild(cell);
      });
      const statusCell = document.createElement("td");
      const status = document.createElement("span");
      status.className = "status " + statusClass(application.status);
      status.textContent = application.status;
      statusCell.appendChild(status);
      row.appendChild(statusCell);
      const actionCell = document.createElement("td");
      const reviewButton = document.createElement("button");
      reviewButton.type = "button";
      reviewButton.className = "aid-review-button";
      reviewButton.dataset.reviewAid = application.id;
      reviewButton.textContent = "Tinjau";
      actionCell.appendChild(reviewButton);
      row.appendChild(actionCell);
      adminRows.appendChild(row);
    });
  }

  function openAidReview(applicationId) {
    if (!canManage()) return;
    const application = getAidApplications().find(function (item) { return item.id === applicationId; });
    if (!application) {
      showToast("Data permohonan tidak ditemukan.");
      return;
    }
    reviewingAidId = applicationId;
    document.getElementById("aidReviewSubtitle").textContent = application.id + " · " + application.date;
    document.getElementById("aidAdminNote").value = application.adminNote || "";
    document.getElementById("aidReviewError").textContent = "";
    const details = document.getElementById("aidReviewDetails");
    details.replaceChildren();
    [
      ["Nama", application.name],
      ["Email", application.email],
      ["Telepon", application.phone],
      ["Kota / kabupaten", application.city],
      ["Komoditas", application.crop],
      ["Luas lahan", application.landSize + " ha · " + application.landStatus],
      ["Anggota kelompok", application.member],
      ["Aktif bertani", application.active],
      ["Bantuan musim ini", application.previousAid],
      ["Pupuk diminta", application.fertilizer + " · " + application.quantity + " paket"],
      ["Alasan", application.reason]
    ].forEach(function (pair) {
      const entry = document.createElement("div");
      const label = document.createElement("span");
      label.textContent = pair[0];
      const value = document.createElement("strong");
      value.textContent = pair[1];
      entry.append(label, value);
      details.appendChild(entry);
    });
    const image = document.getElementById("aidReviewImage");
    const preview = document.getElementById("aidKtpPreview");
    const imageUrl = ktpDocuments.get(applicationId) || null;
    preview.classList.toggle("has-image", Boolean(imageUrl));
    if (imageUrl) image.src = imageUrl;
    else image.removeAttribute("src");
    document.getElementById("approveAidButton").disabled = application.status !== "Menunggu konfirmasi";
    document.getElementById("rejectAidButton").disabled = application.status !== "Menunggu konfirmasi";
    document.getElementById("aidReviewBackdrop").classList.add("open");
  }

  function closeAidReview() {
    document.getElementById("aidReviewBackdrop").classList.remove("open");
    document.getElementById("aidReviewImage").removeAttribute("src");
    reviewingAidId = null;
  }

  async function decideAidApplication(status) {
    if (!canManage()) return;
    const error = document.getElementById("aidReviewError");
    const applications = getAidApplications();
    const application = applications.find(function (item) { return item.id === reviewingAidId; });
    if (!application || application.status !== "Menunggu konfirmasi") {
      error.textContent = "Permohonan ini sudah diproses atau tidak ditemukan.";
      return;
    }
    application.status = status;
    application.adminNote = document.getElementById("aidAdminNote").value.trim();
    application.reviewedAt = new Date().toISOString();
    try {
      const response = await fetch("/pengajuan-pupuk/" + String(application.id).replace("BANTUAN-", ""), { method: "PUT", headers: { "Content-Type": "application/json", Accept: "application/json" }, credentials: "same-origin", body: JSON.stringify({ id_petani: Number(application.idPetani), id_produk: Number(application.idProduk), luas_lahan: Number(application.landSize), komoditas_tanam: application.crop, jumlah_diajukan: Number(application.quantity), alasan: application.reason, status: status === "Disetujui" ? "Disetujui" : "Ditolak", catatan_admin: application.adminNote, tanggal_pengajuan: application.date }) });
      const result = await response.json();
      if (!response.ok || result.status !== "success") throw new Error(result.message || "Gagal memperbarui database.");
    } catch (problem) { error.textContent = problem.message; return; }
    closeAidReview();
    const documentUrl = ktpDocuments.get(application.id);
    if (documentUrl) URL.revokeObjectURL(documentUrl);
    ktpDocuments.delete(application.id);
    remoteAidApplications = null;
    await loadAidApplicationsFromDatabase();
    renderDatabase();
    showToast("Permohonan " + status.toLocaleLowerCase("id") + ".");
  }

  function readStored(key, fallback) {
    const stored = localStorage.getItem(key);
    return stored === null ? fallback : JSON.parse(stored);
  }

  function writeStored(key, value) {
    localStorage.setItem(key, JSON.stringify(value));
  }

  function setAuthMode(mode) {
    const isRegistering = mode === "register";
    authPanel.classList.toggle("registering", isRegistering);
    document.getElementById("registrationForm").hidden = !isRegistering;
    document.getElementById("authEyebrow").textContent = isRegistering ? "GABUNG BERSAMA KAMI" : "SELAMAT DATANG KEMBALI";
    document.getElementById("authTitle").textContent = isRegistering ? "Mulai perjalanan tani Anda" : "Masuk ke AGROHUB";
    document.getElementById("authSubtitle").textContent = isRegistering ? "Daftar menjadi bagian dari komunitas petani." : "Pilih akun dan lanjutkan aktivitas pertanian Anda.";
    document.getElementById("registrationError").textContent = "";
    document.getElementById("loginError").textContent = "";
  }

  function openAuth(mode) {
    setAuthMode(mode || "login");
    authScreen.classList.add("open");
    authScreen.setAttribute("aria-hidden", "false");
    if (mode === "register") {
      document.getElementById("regName").focus();
    } else {
      document.getElementById("loginEmail").focus();
    }
  }

  function closeAuth() {
    authScreen.classList.remove("open");
    authScreen.setAttribute("aria-hidden", "true");
  }

  function closeProfile() {
    document.getElementById("profileBackdrop").classList.remove("open");
  }

  async function openProfile() {
    if (!currentUser || currentUser.role !== "petani") {
      showToast("Profil lengkap hanya tersedia untuk akun petani.");
      return;
    }

    document.getElementById("profileError").textContent = "";
    try {
      const response = await fetch("/profile/me", {
        method: "GET",
        headers: { "Accept": "application/json" },
        credentials: "same-origin"
      });
      const result = await response.json();
      if (!response.ok || result.status !== "success") {
        showToast(result.message || "Profil gagal dimuat.");
        return;
      }

      document.getElementById("profileFullName").value = result.profile.nama;
      document.getElementById("profileEmail").value = result.profile.email;
      document.getElementById("profileAddress").value = result.profile.alamat;
      document.getElementById("profilePhone").value = result.profile.no_telepon;
      document.getElementById("profileDescription").value = result.profile.deskripsi || "";
      document.getElementById("profileBackdrop").classList.add("open");
    } catch (error) {
      showToast("Tidak dapat memuat profil petani.");
      console.error(error);
    }
  }

  function enterApp() {
    landing.hidden = true;
    dashboard.hidden = false;
    window.scrollTo(0, 0);
  }

  function setRole(role, name, email) {
    currentUser = { role: role, name: name, email: email || "" };
    remoteAidApplications = [];
    document.body.classList.toggle("is-admin", role === "admin");
    document.body.classList.toggle("is-farmer", role === "petani");
    document.getElementById("profileName").textContent = name;
    document.getElementById("profileAvatar").textContent = name.split(/\s+/).slice(0, 2).map(function (part) { return part.charAt(0); }).join("").toUpperCase();
    document.getElementById("profileRole").textContent = role === "admin" ? "Administrator" : "Anggota Petani";
    updateWelcome(name);
    // Tampilkan informasi akun pada halaman Profil Saya
    document.getElementById("myProfileName").textContent = name || "-";
    document.getElementById("myProfileEmail").textContent = email || "-";
    document.getElementById("openLoginFromApp").hidden = true;
    document.getElementById("logoutButton").hidden = false;
    document.getElementById("addRecordButton").hidden = role !== "admin";
    document.querySelectorAll(".admin-only").forEach(function (item) { item.hidden = role !== "admin"; });
    const canViewMembers = role === "admin";
    document.getElementById("memberNavLink").hidden = !canViewMembers;
    document.getElementById("anggota").hidden = !canViewMembers;
    if (!canViewMembers) {
      document.getElementById("membersTableBody").replaceChildren();
      document.getElementById("recordFarmer").replaceChildren();
    }
    // Profil Saya hanya tersedia untuk akun petani
    document.getElementById("profileNavLink").hidden = role !== "petani";
    document.getElementById("profilSaya").hidden = role !== "petani";
    enterApp();
    closeAuth();
    renderRecords();
    renderAidApplications();
    if (!canViewMembers) {
      redactMemberNames();
      renderRecentActivities();
    }

    if (role === "admin") {
      loadMembers();
      loadDashboardSummary();
    }
    loadAidApplicationsFromDatabase();
    showToast(role === "admin" ? "Selamat datang, Admin. Fitur pengelolaan aktif." : "Selamat datang di AGROHUB, " + name + ".");
  }

  function setGuest() {
    currentUser = null;
    remoteAidApplications = [];
    document.body.classList.remove("is-admin");
    document.body.classList.remove("is-farmer");
    document.getElementById("openLoginFromApp").hidden = false;
    document.getElementById("logoutButton").hidden = true;
    document.getElementById("addRecordButton").hidden = true;
    document.getElementById("profileName").textContent = "Pengunjung";
    document.getElementById("profileAvatar").textContent = "P";
    document.getElementById("profileRole").textContent = "Mode lihat saja";
    updateWelcome("");
    document.querySelectorAll(".admin-only").forEach(function (item) { item.hidden = true; });
    document.getElementById("memberNavLink").hidden = true;
    document.getElementById("anggota").hidden = true;
    document.getElementById("membersTableBody").replaceChildren();
    document.getElementById("recordFarmer").replaceChildren();
    // Sembunyikan Profil Saya ketika belum login
    document.getElementById("profileNavLink").hidden = true;
    document.getElementById("profilSaya").hidden = true;
    renderDatabase();
    renderAidApplications();
    redactMemberNames();
    renderRecentActivities();
  }

  function canManage() {
    if (!currentUser || currentUser.role !== "admin") {
      showToast("Fitur pengelolaan hanya tersedia untuk Admin.");
      return false;
    }
    return true;
  }

  function formatDate(date) {
    return date.toLocaleDateString("id-ID", { day: "2-digit", month: "short", year: "numeric" });
  }

  function getReportPeriod(date) {
    const reportDate = date || new Date();
    const parts = new Intl.DateTimeFormat("en-US", {
      timeZone: "Asia/Jakarta",
      year: "numeric",
      month: "2-digit"
    }).formatToParts(reportDate);
    const year = Number(parts.find(function (part) { return part.type === "year"; }).value);
    const month = Number(parts.find(function (part) { return part.type === "month"; }).value);
    return {
      key: year + "-" + String(month).padStart(2, "0"),
      label: new Intl.DateTimeFormat("id-ID", { timeZone: "Asia/Jakarta", month: "long", year: "numeric" }).format(reportDate)
    };
  }

  function updateWelcome(name) {
    const now = new Date();
    const timeZone = "Asia/Jakarta";
    const dateText = now.toLocaleDateString("id-ID", { timeZone: timeZone, weekday: "long", day: "2-digit", month: "long", year: "numeric" });
    const period = getReportPeriod(now).label;
    const hour = Number(new Intl.DateTimeFormat("en-GB", { timeZone: timeZone, hour: "2-digit", hourCycle: "h23" }).format(now));
    const greeting = hour < 5 ? "Selamat dini hari" : (hour < 11 ? "Selamat pagi" : (hour < 15 ? "Selamat siang" : (hour < 18 ? "Selamat sore" : "Selamat malam")));
    const dateNode = document.getElementById("welcomeDate") || document.querySelector(".welcome-row .eyebrow");
    const greetingNode = document.getElementById("welcomeGreeting") || document.querySelector(".welcome-row h2");
    const periodNode = document.getElementById("welcomePeriod");
    if (dateNode) dateNode.textContent = dateText;
    if (greetingNode) greetingNode.textContent = greeting + (name ? ", " + name : "") + "!";
    if (periodNode) periodNode.textContent = "Periode: " + period;
    const reportPeriod = document.getElementById("reportPeriod");
    const reportPeriodBadge = document.getElementById("reportPeriodBadge");
    if (reportPeriod) reportPeriod.textContent = period;
    if (reportPeriodBadge) reportPeriodBadge.textContent = period;
  }

  function renderRecentActivities() {
    const list = document.querySelector(".activity-list");
    if (!list) return;
    const rows = Array.from(document.querySelectorAll("#anggota tbody tr, #panen tbody tr, #penjualan tbody tr, #distribusi tbody tr"));
    const activities = rows.slice(0, 4).map(function (row) {
      const cells = Array.from(row.cells).map(function (cell) { return cell.textContent.trim(); });
      return { title: cells[0] || "Data koperasi diperbarui", detail: cells.slice(1, 3).join(" · "), time: cells[1] || "Terbaru" };
    });
    if (!activities.length) return;
    list.replaceChildren();
    activities.forEach(function (item) {
      const entry = document.createElement("div");
      entry.className = "activity-item";
      entry.innerHTML = '<span class="activity-symbol tone-green">•</span><div class="activity-copy"><strong></strong><p></p></div><span class="activity-time"></span>';
      entry.querySelector("strong").textContent = item.title;
      entry.querySelector("p").textContent = item.detail;
      entry.querySelector(".activity-time").textContent = item.time;
      list.appendChild(entry);
    });
  }

  function redactMemberNames() {
    document.querySelectorAll("#panen tbody tr, #distribusi tbody tr").forEach(function (row) {
      if (row.cells[1]) row.cells[1].textContent = "Anggota";
    });
    document.querySelectorAll("#penjualan tbody tr").forEach(function (row) {
      if (row.cells[2]) row.cells[2].textContent = "Pembeli";
    });
  }

 

function setFormLabels() {
  const labels = {
    panen: ["Nama anggota", "Komoditas", "Jumlah"],
    penjualan: ["Nama pembeli", "Produk / komoditas", "Nilai / jumlah"],
    distribusi: ["Nama anggota", "Produk saprotan", "Jumlah"],
    anggota: ["Nama anggota", "Wilayah", "Komoditas utama"]
  };

  const type = recordType.value;
  const current = labels[type];

  const isPanen = type === "panen";
  const isAnggota = type === "anggota";

  document.getElementById("nameLabel").textContent = current[0];
  document.getElementById("detailLabel").textContent = current[1];
  document.getElementById("amountLabel").textContent = current[2];
  document.getElementById("recordDetail").placeholder = type === "distribusi" ? "Contoh: Pupuk Kompos Organik" : (type === "penjualan" ? "Contoh: Jagung Manis" : "Contoh: Jagung manis");

  const farmerField = document.getElementById("farmerField");
  const harvestDateField = document.getElementById("harvestDateField");
  const recordName = document.getElementById("recordName");
  const memberFields = document.getElementById("memberFields");

  // Tampilkan field sesuai jenis data
  farmerField.hidden = !isPanen;
  harvestDateField.hidden = !isPanen;
  memberFields.hidden = !isAnggota;

  // Input nama manual disembunyikan untuk hasil panen
  recordName.parentElement.hidden = isPanen;

  // Atur validasi hasil panen
  document.getElementById("recordFarmer").required = isPanen;
  document.getElementById("harvestDate").required = isPanen;

  // Atur validasi nama anggota
  recordName.required = !isPanen;

  // Atur validasi khusus anggota
  document.getElementById("memberEmail").required = isAnggota;
  document.getElementById("memberPassword").required = isAnggota;
  document.getElementById("memberAddress").required = isAnggota;
  document.getElementById("memberPhone").required = isAnggota;

  // Input komoditas dan jumlah tidak diperlukan untuk anggota
  document.getElementById("recordDetail").required = !isAnggota;
  document.getElementById("recordAmount").required = !isAnggota;

  document.getElementById("recordDetail").parentElement.hidden = isAnggota;
  document.getElementById("recordAmount").parentElement.hidden = isAnggota;
}

  function appendCell(row, value, options) {
    const cell = document.createElement("td");
    if (options && options.strong) {
      const strong = document.createElement("strong");
      strong.textContent = value;
      cell.appendChild(strong);
    } else if (options && options.status) {
      const status = document.createElement("span");
      status.className = "status " + options.status;
      status.textContent = value;
      cell.appendChild(status);
    } else {
      cell.textContent = value;
    }
    row.appendChild(cell);
  }

  function appendHarvestEditAction(row) {
    const cell = document.createElement("td");
    cell.className = "admin-only";
    cell.hidden = !currentUser || currentUser.role !== "admin";
    const button = document.createElement("button");
    button.type = "button";
    button.className = "row-edit-button";
    button.dataset.editHarvest = "";
    button.textContent = "Ubah";
    cell.appendChild(button);
    row.appendChild(cell);
  }

  function makeRecordRow(record) {
    const row = document.createElement("tr");
    row.dataset.recordId = record.id;
    if (record.type === "panen") {
      [record.date, record.name, record.detail, record.amount, "Belum dinilai", "Tercatat"].forEach(function (value, index) {
        appendCell(row, value, index === 5 ? { status: "good" } : index === 1 ? { strong: true } : null);
      });
      appendHarvestEditAction(row);
    } else if (record.type === "penjualan") {
      [record.id, record.date, record.name, record.detail, record.amount, "Menunggu"].forEach(function (value, index) {
        appendCell(row, value, index === 0 || index === 2 ? { strong: true } : index === 5 ? { status: "pending" } : null);
      });
    } else if (record.type === "distribusi") {
      [record.date, record.name, record.detail, record.amount, "Menunggu"].forEach(function (value, index) {
        appendCell(row, value, index === 1 ? { strong: true } : index === 4 ? { status: "pending" } : null);
      });
    } else if (record.type === "anggota") {
      [record.name, record.id, record.city, record.detail, "Aktif"].forEach(function (value, index) {
        appendCell(row, value, index === 0 || index === 1 ? { strong: true } : index === 4 ? { status: "good" } : null);
      });
    }
    return row;
  }

  function renderRecords() {
    const records = readStored(recordStorageKey, []);
    records.forEach(function (record) {
      const isAdmin = currentUser && currentUser.role === "admin";
      if (record.type === "anggota" && !isAdmin) return;
      if (document.querySelector('[data-record-id="' + record.id + '"]')) return;
      const sectionId = record.type === "distribusi" ? "distribusi" : record.type;
      const table = document.querySelector("#" + sectionId + " tbody");
      const visibleRecord = !isAdmin && (record.type === "panen" || record.type === "distribusi")
        ? Object.assign({}, record, { name: "Anggota" })
        : record;
      if (table) table.prepend(makeRecordRow(visibleRecord));
    });

    const edits = readStored(harvestEditStorageKey, {});
    document.querySelectorAll("#panen tbody tr[data-seed-harvest]").forEach(function (row) {
      const values = edits[row.dataset.seedHarvest];
      if (!values) return;
      [1, 2, 3].forEach(function (cellIndex, valueIndex) {
        row.cells[cellIndex].textContent = values[valueIndex];
      });
    });
    renderDatabase();
    renderRecentActivities();
  }

  async function loadSalesAndDistribution() {
    const requests = [
      ["/penjualan", "#penjualan tbody", function (item) { const isAdmin = currentUser && currentUser.role === "admin"; return [item.id_penjualan || item.id, item.tanggal_penjualan, item.nama_pembeli || (isAdmin ? item.nama_petani : "") || "Pembeli", item.nama_komoditas || item.keterangan || "-", "Rp " + Number(item.total_harga || 0).toLocaleString("id-ID"), item.status || "Menunggu"]; }],
      ["/distribusi-saprotan", "#distribusi table tbody", function (item) { const isAdmin = currentUser && currentUser.role === "admin"; return [item.tanggal_distribusi, isAdmin ? item.nama_petani || "Anggota" : "Anggota", item.nama_produk || "-", item.jumlah, item.status || "Diproses"]; }]
    ];
    await Promise.all(requests.map(async function (config) {
      try {
        const targetBody = document.querySelector(config[1]);
        if (targetBody) targetBody.replaceChildren();
        const response = await fetch(config[0], { headers: { Accept: "application/json" } });
        const result = await response.json();
        if (!response.ok || result.status !== "success") return;
        const body = document.querySelector(config[1]);
        if (!body) return;
        body.replaceChildren();
        (result.data || []).forEach(function (item) {
          const row = document.createElement("tr");
          config[2](item).forEach(function (value, index, values) {
            const cell = document.createElement("td");
            if (index === 0 && config[0] === "/penjualan") { const strong = document.createElement("strong"); strong.textContent = value || "-"; cell.appendChild(strong); }
            else if (index === values.length - 1) { const status = document.createElement("span"); status.className = "status " + (String(value).toLowerCase().includes("selesai") || String(value).toLowerCase().includes("salur") ? "good" : "pending"); status.textContent = value; cell.appendChild(status); }
            else cell.textContent = value;
            row.appendChild(cell);
          });
          if (config[0] === "/penjualan" && item.id_penjualan) {
            const actionCell = document.createElement("td");
            const action = document.createElement("button");
            action.type = "button";
            action.className = "row-edit-button";
            action.textContent = String(item.status || "").toLowerCase() === "selesai" ? "Menunggu" : "Selesai";
            action.addEventListener("click", async function () {
              if (!canManage()) return;
              const nextStatus = action.textContent;
              const response = await fetch("/penjualan/" + item.id_penjualan, { method: "PUT", headers: { "Content-Type": "application/json", Accept: "application/json" }, credentials: "same-origin", body: JSON.stringify({ id_panen: Number(item.id_panen), tanggal_penjualan: item.tanggal_penjualan, jumlah_kg: Number(item.jumlah_kg), harga_per_kg: Number(item.harga_per_kg), total_harga: Number(item.total_harga), status: nextStatus, keterangan: item.keterangan || "" }) });
              if (!response.ok) { showToast("Status penjualan gagal diperbarui."); return; }
              showToast("Status penjualan diperbarui menjadi " + nextStatus + ".");
              await loadSalesAndDistribution();
            });
            actionCell.appendChild(action);
            row.appendChild(actionCell);
          }
          body.appendChild(row);
        });
        renderDatabase();
      } catch (error) { console.error("Gagal memuat " + config[0], error); }
    }));
  }

  function readDatabaseSources() {
    const data = [];
    document.querySelectorAll("#anggota tbody tr").forEach(function (row) {
      if (row.cells.length < 5) return;
      const name = row.cells[0].querySelector("strong");
      data.push({
        date: "Keanggotaan aktif",
        type: "anggota",
        typeLabel: "Anggota",
        name: name ? name.textContent.trim() : row.cells[0].textContent.trim(),
        detail: row.cells[2].textContent.trim() + " · " + row.cells[3].textContent.trim(),
        amount: row.cells[1].textContent.trim(),
        status: row.cells[4].textContent.trim()
      });
    });
    document.querySelectorAll("#harga .price-card").forEach(function (card) {
      data.push({
        date: "Harga hari ini",
        type: "harga",
        typeLabel: "Harga",
        name: card.querySelector(".price-title strong").textContent.trim(),
        detail: "Harga acuan pasar per kilogram",
        amount: card.querySelector(".price-value").textContent.trim(),
        status: "Aktif"
      });
    });
    document.querySelectorAll("#panen tbody tr").forEach(function (row) {
  if (row.cells.length < 6) return;

  data.push({
    date: row.cells[0].textContent.trim(),
    type: "panen",
    typeLabel: "Hasil panen",
    name: row.cells[1].textContent.trim(),
    detail: row.cells[2].textContent.trim(),
    amount: row.cells[3].textContent.trim(),
    status: row.cells[5].textContent.trim()
  });
});
    document.querySelectorAll("#penjualan tbody tr").forEach(function (row) {
      data.push({ date: row.cells[1].textContent.trim(), type: "penjualan", typeLabel: "Penjualan", name: row.cells[2].textContent.trim(), detail: row.cells[3].textContent.trim(), amount: row.cells[4].textContent.trim(), status: row.cells[5].textContent.trim() });
    });
    document.querySelectorAll("#distribusi tbody tr").forEach(function (row) {
      data.push({ date: row.cells[0].textContent.trim(), type: "distribusi", typeLabel: "Distribusi", name: row.cells[1].textContent.trim(), detail: row.cells[2].textContent.trim(), amount: row.cells[3].textContent.trim(), status: row.cells[4].textContent.trim() });
    });
    document.querySelectorAll("#distribusi .supply-tile").forEach(function (tile) {
      data.push({
        date: "Stok tersedia",
        type: "stok",
        typeLabel: "Stok saprotan",
        name: tile.querySelector(".supply-copy strong").textContent.trim(),
        detail: tile.querySelector(".supply-copy p").textContent.trim(),
        amount: tile.querySelector(".stock-row strong").textContent.trim(),
        status: "Tersedia"
      });
    });
    getAidApplications().forEach(function (application) {
      data.push({
        date: application.date,
        type: "bantuan",
        typeLabel: "Bantuan pupuk",
        name: application.name,
        detail: application.city + " · " + application.crop + " · " + application.fertilizer,
        amount: application.quantity + " paket",
        status: application.status
      });
    });
    const remoteTypes = new Set(remoteDatabaseData.map(function (item) { return item.type; }));
    return data.filter(function (item) { return !remoteTypes.has(item.type); }).concat(remoteDatabaseData);
  }

  async function loadDatabaseSources() {
    const endpoints = [
      ["/harga-komoditas", "harga", "Harga", function (item) { return [item.nama_komoditas || item.komoditas || "-", "Harga komoditas", "Rp " + Number(item.harga || item.harga_per_kg || 0).toLocaleString("id-ID"), "Aktif"]; }],
      ["/produk", "stok", "Stok saprotan", function (item) { return [item.nama_produk || "-", item.keterangan || "Produk saprotan", (item.stok || item.jumlah || 0) + " unit", "Tersedia"]; }],
      ["/pengajuan-pupuk", "bantuan", "Bantuan pupuk", function (item) { return [item.nama || item.nama_petani || "-", item.jenis_pupuk || item.keterangan || "Pengajuan bantuan", (item.jumlah || item.quantity || 0) + " paket", item.status || "Menunggu"]; }]
    ];
    const loaded = await Promise.all(endpoints.map(async function (endpoint) {
      try {
        const response = await fetch(endpoint[0], { headers: { Accept: "application/json" } });
        const result = await response.json();
        if (!response.ok || result.status !== "success") return [];
        return (result.data || []).map(function (item) { const values = endpoint[3](item); return { date: item.tanggal_update || item.tanggal_pengajuan || "Tersimpan", type: endpoint[1], typeLabel: endpoint[2], name: values[0], detail: values[1], amount: values[2], status: values[3] }; });
      } catch (error) { return []; }
    }));
    remoteDatabaseData = loaded.reduce(function (all, items) { return all.concat(items); }, []);
    renderDatabase();
  }

  async function loadPricesFromDatabase() {
    const grid = document.querySelector("#harga .price-grid");
    if (!grid) return;
    try {
      const response = await fetch("/harga-komoditas", { headers: { Accept: "application/json" } });
      const result = await response.json();
      if (!response.ok || result.status !== "success" || !Array.isArray(result.data)) {
        throw new Error("Respons harga komoditas tidak valid.");
      }
      const items = result.data;
      const priceSelect = document.getElementById("priceCrop");
      if (!items.length) {
        const empty = document.createElement("p");
        empty.className = "price-empty-state";
        empty.textContent = "Belum ada data harga komoditas.";
        grid.replaceChildren(empty);
        if (priceSelect) {
          const option = document.createElement("option");
          option.value = "";
          option.textContent = "Belum ada komoditas";
          priceSelect.replaceChildren(option);
        }
        renderDatabase();
        return;
      }

      grid.replaceChildren();
      if (priceSelect) {
        const placeholder = document.createElement("option");
        placeholder.value = "";
        placeholder.textContent = "Pilih komoditas";
        priceSelect.replaceChildren(placeholder);
      }
      let firstCrop = "";
      items.forEach(function (item) {
        const name = String(item.nama_komoditas || "").trim();
        const amount = Number(item.harga_per_kg);
        if (!name || item.harga_per_kg === null || item.harga_per_kg === undefined || !String(item.harga_per_kg).trim() || !Number.isFinite(amount)) {
          throw new Error("Data harga komoditas tidak lengkap.");
        }
        const card = document.createElement("article");
        card.className = "price-card";
        card.dataset.crop = name;
        const cropIcons = { "cabai": "🌶️", "tomat": "🍅", "jagung": "🌽", "pakcoy": "🥬", "padi": "🌾" };
        const icon = Object.keys(cropIcons).find(function (key) { return name.toLowerCase().includes(key); });
        card.innerHTML = '<div class="price-title"><span class="crop-icon"></span><span><strong></strong><small></small></span></div><div class="price-value"></div><div class="price-change">Perbandingan harga belum tersedia</div>';
        card.querySelector(".crop-icon").textContent = icon ? cropIcons[icon] : "🌱";
        card.querySelector("strong").textContent = name;
        card.querySelector(".price-title small").textContent = item.satuan ? "per " + item.satuan : "Satuan belum tersedia";
        card.querySelector(".price-value").textContent = currency(amount);
        grid.appendChild(card);
        if (priceSelect) {
          const option = document.createElement("option");
          option.value = name;
          option.textContent = name;
          priceSelect.appendChild(option);
        }
        if (!firstCrop) firstCrop = name;
      });
      if (priceSelect) priceSelect.value = firstCrop;
      renderDatabase();
    } catch (error) {
      console.error("Gagal memuat harga database", error);
      const message = document.createElement("p");
      message.className = "price-empty-state";
      message.textContent = "Data harga gagal dimuat.";
      grid.replaceChildren(message);
      const priceSelect = document.getElementById("priceCrop");
      if (priceSelect) {
        const option = document.createElement("option");
        option.value = "";
        option.textContent = "Harga gagal dimuat";
        priceSelect.replaceChildren(option);
      }
    }
  }

  async function loadProductsFromDatabase() {
    const grid = document.querySelector("#distribusi .supply-grid");
    if (!grid) return;
    try {
      const response = await fetch("/produk", { headers: { Accept: "application/json" } });
      const result = await response.json();
      if (!response.ok || result.status !== "success" || !Array.isArray(result.data)) {
        throw new Error("Respons produk tidak valid.");
      }
      const products = result.data;
      const fertilizerSelect = document.getElementById("aidFertilizer");
      if (fertilizerSelect) {
        fertilizerSelect.replaceChildren();
        const placeholder = document.createElement("option"); placeholder.value = ""; placeholder.textContent = "Pilih pupuk"; fertilizerSelect.appendChild(placeholder);
        products.forEach(function (item) {
          const name = String(item.nama_produk || "").trim();
          if (!name) throw new Error("Nama produk tidak tersedia.");
          const option = document.createElement("option");
          option.value = name;
          option.textContent = name;
          fertilizerSelect.appendChild(option);
        });
      }
      grid.replaceChildren();
      if (!products.length) {
        const empty = document.createElement("p");
        empty.className = "supply-empty-state";
        empty.textContent = "Belum ada data persediaan.";
        grid.appendChild(empty);
        renderDatabase();
        return;
      }
      products.forEach(function (item) {
        const name = String(item.nama_produk || "").trim();
        if (!name) throw new Error("Nama produk tidak tersedia.");
        const stockValue = item.stok;
        const stock = Number(stockValue);
        const hasStock = stockValue !== null && stockValue !== undefined && String(stockValue).trim() !== "" && Number.isFinite(stock);
        const tile = document.createElement("article"); tile.className = "supply-tile";
        tile.innerHTML = '<div class="supply-card"><div class="supply-art">-</div><div class="supply-copy"><strong></strong><p></p><div class="stock-row"><span>Stok tersedia</span><strong></strong></div><div class="stock-track"><span></span></div></div></div>';
        tile.querySelector(".supply-copy strong").textContent = name;
        tile.querySelector(".supply-copy p").textContent = String(item.deskripsi || "").trim() || "Deskripsi belum tersedia";
        tile.querySelector(".stock-row strong").textContent = hasStock ? stock.toLocaleString("id-ID") + " unit" : "Stok belum tersedia";
        if (hasStock) {
          tile.querySelector(".stock-track span").style.width = Math.max(0, Math.min(100, stock)) + "%";
        } else {
          tile.querySelector(".stock-track").hidden = true;
        }
        grid.appendChild(tile);
      });
      renderDatabase();
    } catch (error) {
      console.error("Gagal memuat produk database", error);
      const message = document.createElement("p");
      message.className = "supply-empty-state";
      message.textContent = "Data persediaan gagal dimuat.";
      grid.replaceChildren(message);
      const fertilizerSelect = document.getElementById("aidFertilizer");
      if (fertilizerSelect) {
        const option = document.createElement("option");
        option.value = "";
        option.textContent = "Data produk gagal dimuat";
        fertilizerSelect.replaceChildren(option);
      }
    }
  }

  function monthKeyFromDate(value, fieldName) {
    const date = String(value || "");
    if (!/^\d{4}-\d{2}-\d{2}/.test(date)) {
      throw new Error("Tanggal " + fieldName + " tidak valid.");
    }
    return date.slice(0, 7);
  }

  function sumField(items, fieldName) {
    return items.reduce(function (sum, item) {
      const rawValue = item[fieldName];
      const value = Number(rawValue);
      if (rawValue === null || rawValue === undefined || (typeof rawValue === "string" && !rawValue.trim()) || !Number.isFinite(value)) {
        throw new Error("Nilai " + fieldName + " pada data laporan tidak valid.");
      }
      return sum + value;
    }, 0);
  }

  function renderSalesChart(sales, monthCount) {
    const chartLine = document.querySelector("#overview .chart [data-sales-line]");
    const chartArea = document.querySelector("#overview .chart [data-sales-area]");
    const chartMarker = document.querySelector("#overview .chart [data-sales-marker]");
    const chartLabels = document.getElementById("salesChartLabels");
    const chartEmpty = document.getElementById("salesChartEmpty");
    if (!chartLine || !chartArea || !chartLabels || !chartEmpty) return;

    chartLine.setAttribute("d", "");
    chartArea.setAttribute("d", "");
    if (chartMarker) chartMarker.setAttribute("visibility", "hidden");
    chartLabels.replaceChildren();
    chartEmpty.textContent = "Belum ada transaksi pada periode ini.";
    try {
      const period = getReportPeriod();
      const year = Number(period.key.slice(0, 4));
      const month = Number(period.key.slice(5, 7));
      const months = Array.from({ length: monthCount }, function (_, index) {
        const date = new Date(Date.UTC(year, month - monthCount + index, 1));
        return {
          key: date.getUTCFullYear() + "-" + String(date.getUTCMonth() + 1).padStart(2, "0"),
          label: new Intl.DateTimeFormat("id-ID", { month: "short", timeZone: "UTC" }).format(date)
        };
      });
      const monthlyTotals = new Map(months.map(function (item) { return [item.key, 0]; }));
      sales.forEach(function (item) {
        const key = monthKeyFromDate(item.tanggal_penjualan, "penjualan");
        if (!monthlyTotals.has(key)) return;
        const amount = Number(item.total_harga);
        if (item.total_harga === null || item.total_harga === undefined || (typeof item.total_harga === "string" && !item.total_harga.trim()) || !Number.isFinite(amount)) {
          throw new Error("Nilai total penjualan pada grafik tidak valid.");
        }
        monthlyTotals.set(key, monthlyTotals.get(key) + amount);
      });
      months.forEach(function (item) {
        const label = document.createElement("span");
        label.textContent = item.label;
        chartLabels.appendChild(label);
      });

      const values = months.map(function (item) { return monthlyTotals.get(item.key); });
      const hasSales = values.some(function (value) { return value > 0; });
      chartEmpty.hidden = hasSales;
      if (!hasSales) return;

      const maximum = Math.max.apply(null, values);
      const points = values.map(function (value, index) {
        const x = 35 + index * (555 / Math.max(1, values.length - 1));
        const y = 145 - value / maximum * 110;
        return { x: x, y: y };
      });
      const line = points.map(function (point, index) {
        return (index ? "L " : "M ") + point.x.toFixed(1) + " " + point.y.toFixed(1);
      }).join(" ");
      chartLine.setAttribute("d", line);
      chartArea.setAttribute("d", line + " L 590 155 L 35 155 Z");
      if (chartMarker) {
        const lastPoint = points[points.length - 1];
        chartMarker.setAttribute("cx", lastPoint.x.toFixed(1));
        chartMarker.setAttribute("cy", lastPoint.y.toFixed(1));
        chartMarker.setAttribute("visibility", "visible");
      }
    } catch (error) {
      console.error("Gagal memuat grafik penjualan", error);
      chartEmpty.textContent = "Data grafik tidak tersedia.";
      chartEmpty.hidden = false;
    }
  }

  async function loadDashboardSummary() {
    try {
      const endpoints = ["/petani/count", "/hasil-panen", "/penjualan", "/distribusi-saprotan"];
      const results = await Promise.all(endpoints.map(async function (url) {
        const response = await fetch(url, { headers: { Accept: "application/json" }, credentials: "same-origin" });
        const result = await response.json();
        if (!response.ok || result.status !== "success") {
          throw new Error("Gagal mengambil data laporan dari " + url + ".");
        }
        return result;
      }));
      const memberCountValue = results[0].total;
      const memberCount = Number(memberCountValue);
      const harvests = results[1].data;
      const sales = results[2].data;
      const distributions = results[3].data;
      if (memberCountValue === null || memberCountValue === undefined || (typeof memberCountValue === "string" && !memberCountValue.trim()) || !Number.isInteger(memberCount) || memberCount < 0 || !Array.isArray(harvests) || !Array.isArray(sales) || !Array.isArray(distributions)) {
        throw new Error("Respons data dashboard tidak lengkap.");
      }

      const period = getReportPeriod();
      const periodHarvests = harvests.filter(function (item) { return monthKeyFromDate(item.tanggal_panen, "panen") === period.key; });
      const periodSales = sales.filter(function (item) { return monthKeyFromDate(item.tanggal_penjualan, "penjualan") === period.key; });
      const harvestTotal = sumField(periodHarvests, "jumlah_kg");
      const salesTotal = sumField(periodSales, "total_harga");
      const previousDate = new Date(Date.UTC(Number(period.key.slice(0, 4)), Number(period.key.slice(5, 7)) - 2, 1));
      const previousMonthKey = previousDate.getUTCFullYear() + "-" + String(previousDate.getUTCMonth() + 1).padStart(2, "0");
      const previousHarvests = harvests.filter(function (item) { return monthKeyFromDate(item.tanggal_panen, "panen") === previousMonthKey; });
      const previousHarvestTotal = sumField(previousHarvests, "jumlah_kg");
      dashboardSalesRecords = sales;
      const hasDistributionStatuses = distributions.every(function (item) { return Boolean(String(item.status || "").trim()); });
      const pendingDistributions = hasDistributionStatuses
        ? distributions.filter(function (item) { return !/selesai|tersalur/i.test(item.status); }).length
        : null;
      const formatCurrency = function (value) { return "Rp " + value.toLocaleString("id-ID"); };
      const statValues = {
        members: memberCount.toLocaleString("id-ID"),
        harvest: harvestTotal.toLocaleString("id-ID") + " kg",
        sales: formatCurrency(salesTotal),
        distributions: pendingDistributions === null ? "Tidak tersedia" : pendingDistributions.toLocaleString("id-ID") + " pesanan"
      };
      Object.keys(statValues).forEach(function (key) {
        const node = document.querySelector('[data-stat="' + key + '"]');
        if (node) node.textContent = statValues[key];
      });
      const reportValues = {
        sales: formatCurrency(salesTotal),
        payments: "Belum tersedia",
        costs: "Belum tersedia",
        shu: "Belum tersedia",
        harvest: harvestTotal.toLocaleString("id-ID") + " kg",
        transactions: periodSales.length.toLocaleString("id-ID") + " transaksi",
        "active-members": "Belum tersedia"
      };
      Object.keys(reportValues).forEach(function (key) {
        const node = document.querySelector('[data-report-field="' + key + '"]');
        if (node) node.textContent = reportValues[key];
      });
      const harvestComparison = document.getElementById("reportHarvestComparison");
      if (harvestComparison) {
        if (previousHarvests.length && previousHarvestTotal > 0) {
          const change = (harvestTotal - previousHarvestTotal) / previousHarvestTotal * 100;
          const previousMonthLabel = new Intl.DateTimeFormat("id-ID", { month: "long", timeZone: "UTC" }).format(previousDate);
          harvestComparison.textContent = (change >= 0 ? "↑ " : "↓ ") + Math.abs(change).toLocaleString("id-ID", { maximumFractionDigits: 1 }) + "% dibanding " + previousMonthLabel;
        } else {
          harvestComparison.textContent = "Data pembanding panen belum tersedia.";
        }
      }

      const reportStatus = document.getElementById("reportDataStatus");
      if (reportStatus) {
        reportStatus.textContent = "Data dihitung dari transaksi periode " + period.label + ".";
        reportStatus.hidden = false;
      }
      renderSalesChart(sales, Number(document.getElementById("salesChartPeriod").value));
    } catch (error) {
      console.error("Gagal memuat ringkasan dashboard", error);
      dashboardSalesRecords = [];
      document.querySelectorAll("[data-stat], [data-report-field]").forEach(function (node) {
        node.textContent = "Tidak tersedia";
      });
      const reportStatus = document.getElementById("reportDataStatus");
      if (reportStatus) {
        reportStatus.textContent = "Data laporan gagal dimuat.";
        reportStatus.hidden = false;
      }
      renderSalesChart([], Number(document.getElementById("salesChartPeriod").value));
      const chartEmpty = document.getElementById("salesChartEmpty");
      if (chartEmpty) {
        chartEmpty.textContent = "Data grafik gagal dimuat.";
        chartEmpty.hidden = false;
      }
    }
  }

  async function loadRecentActivities() {
    try {
      const response = await fetch("/aktivitas-terkini", { headers: { Accept: "application/json" } });
      const result = await response.json();
      const list = document.querySelector(".activity-list");
      if (!list || !response.ok || result.status !== "success") return;
      list.replaceChildren();
      (result.data || []).forEach(function (item) {
        if ((!currentUser || currentUser.role !== "admin") && item.jenis === "Anggota baru") return;
        const entry = document.createElement("div"); entry.className = "activity-item";
        entry.innerHTML = '<span class="activity-symbol tone-green">•</span><div class="activity-copy"><strong></strong><p></p></div><span class="activity-time"></span>';
        entry.querySelector("strong").textContent = item.jenis;
        entry.querySelector("p").textContent = item.judul + " · " + (item.rincian || "");
        entry.querySelector(".activity-time").textContent = item.tanggal;
        list.appendChild(entry);
      });
    } catch (error) { console.error("Gagal memuat aktivitas", error); }
  }

  async function migrateLocalSales() {
    const localSales = readStored(recordStorageKey, []).filter(function (record) { return record.type === "penjualan"; });
    if (!localSales.length || !currentUser || currentUser.role !== "admin") return;
    try {
      const harvestResult = await (await fetch("/hasil-panen", { headers: { Accept: "application/json" } })).json();
      const harvest = (harvestResult.data || [])[0];
      if (!harvest) return;
      const remaining = readStored(recordStorageKey, []).filter(function (record) { return record.type !== "penjualan"; });
      for (const record of localSales) {
        const total = Number(String(record.amount).replace(/[^0-9]/g, ""));
        if (!total) continue;
        const response = await fetch("/penjualan", { method: "POST", headers: { "Content-Type": "application/json", Accept: "application/json" }, credentials: "same-origin", body: JSON.stringify({ id_panen: Number(harvest.id_panen), tanggal_penjualan: new Date().toISOString().slice(0, 10), jumlah_kg: Number(harvest.jumlah_kg || 1), harga_per_kg: total / Number(harvest.jumlah_kg || 1), total_harga: total, status: "Selesai", keterangan: record.name + " - " + record.detail }) });
        if (!response.ok) remaining.push(record);
      }
      writeStored(recordStorageKey, remaining);
      await loadSalesAndDistribution();
    } catch (error) { console.error("Migrasi penjualan lokal gagal", error); }
  }

  function parseHarvestKilograms(value) {
    const text = String(value).trim().toLowerCase();
    if (!/\bkg\b|\bton\b|\btonase\b/.test(text)) return null;
    const match = text.match(/[\d.,]+/);
    if (!match) return null;
    let numberText = match[0];
    if (numberText.indexOf(",") !== -1) {
      numberText = numberText.replace(/\./g, "").replace(",", ".");
    } else if (/\.\d{3}$/.test(numberText)) {
      numberText = numberText.replace(/\./g, "");
    }
    const amount = Number(numberText);
    if (!Number.isFinite(amount)) return null;
    return /\bton\b|\btonase\b/.test(text) ? amount * 1000 : amount;
  }

  function formatChartValue(value) {
    if (value >= 1000) return (value / 1000).toLocaleString("id-ID", { maximumFractionDigits: 1 }) + " t";
    return Math.round(value).toLocaleString("id-ID") + " kg";
  }

  function renderDatabaseCharts(data) {
    const harvestEntries = Array.from(document.querySelectorAll("#panen tbody tr"))
  .filter(function (row) {
    return row.cells.length >= 6;
  })
  .slice(0, 7)
  .map(function (row) {
    return {
      crop: row.cells[2].textContent.trim(),
      kilograms: parseHarvestKilograms(row.cells[3].textContent)
    };
  })
  .filter(function (entry) {
    return entry.kilograms !== null;
  });
    const harvestLine = document.getElementById("dbHarvestLine");
    const harvestArea = document.getElementById("dbHarvestArea");
    const harvestChart = document.getElementById("dbHarvestChart");
    const harvestLabels = document.getElementById("dbHarvestLabels");
    const harvestEmpty = document.getElementById("dbHarvestEmpty");
    harvestLabels.replaceChildren();
    harvestChart.querySelectorAll(".db-data-point").forEach(function (point) { point.remove(); });
    if (harvestEntries.length === 0) {
      harvestLine.setAttribute("d", "");
      harvestArea.setAttribute("d", "");
      harvestEmpty.hidden = false;
      ["dbAxisTop", "dbAxisHigh", "dbAxisLow"].forEach(function (id) {
        document.getElementById(id).textContent = "0 kg";
      });
    } else {
      harvestEmpty.hidden = true;
      const maximum = Math.max.apply(null, harvestEntries.map(function (entry) { return entry.kilograms; }));
      const scale = maximum > 0 ? maximum * 1.15 : 1;
      document.getElementById("dbAxisTop").textContent = formatChartValue(scale);
      document.getElementById("dbAxisHigh").textContent = formatChartValue(scale * 0.66);
      document.getElementById("dbAxisLow").textContent = formatChartValue(scale * 0.33);
      const points = harvestEntries.map(function (entry, index) {
        const x = harvestEntries.length === 1 ? 210 : 5 + (410 * index / (harvestEntries.length - 1));
        const y = 130 - (entry.kilograms / scale * 105);
        const label = document.createElement("span");
        label.textContent = entry.crop.length > 9 ? entry.crop.slice(0, 8) + "…" : entry.crop;
        label.title = entry.crop + " · " + formatChartValue(entry.kilograms);
        harvestLabels.appendChild(label);
        return { x: x, y: y };
      });
      points.forEach(function (point, index) {
        const circle = document.createElementNS("http://www.w3.org/2000/svg", "circle");
        circle.setAttribute("class", "db-data-point");
        circle.setAttribute("cx", point.x);
        circle.setAttribute("cy", point.y);
        circle.setAttribute("r", "4");
        circle.setAttribute("fill", "#86b9e8");
        circle.setAttribute("stroke", "#172b38");
        circle.setAttribute("stroke-width", "2");
        circle.setAttribute("data-value", formatChartValue(harvestEntries[index].kilograms));
        harvestChart.appendChild(circle);
      });
      const linePath = points.map(function (point, index) {
        return (index === 0 ? "M " : "L ") + point.x.toFixed(1) + " " + point.y.toFixed(1);
      }).join(" ");
      harvestLine.setAttribute("d", linePath);
      harvestArea.setAttribute("d", linePath + " L " + points[points.length - 1].x.toFixed(1) + " 140 L " + points[0].x.toFixed(1) + " 140 Z");
    }

    const categories = [
      ["anggota", "Anggota"],
      ["harga", "Harga"],
      ["panen", "Panen"],
      ["penjualan", "Jual"],
      ["distribusi", "Distribusi"],
      ["stok", "Stok"],
      ["bantuan", "Bantuan"]
    ].map(function (category) {
      return {
        key: category[0],
        label: category[1],
        count: data.filter(function (item) { return item.type === category[0]; }).length
      };
    });
    const chart = document.getElementById("databaseCategoryChart");
    chart.replaceChildren();
    const highestCount = Math.max.apply(null, categories.map(function (category) { return category.count; }));
    document.getElementById("databaseCategoryEmpty").hidden = highestCount > 0;
    categories.forEach(function (category) {
      const group = document.createElement("div");
      group.className = "database-bar-group";
      const pair = document.createElement("div");
      pair.className = "bar-pair";
      const bar = document.createElement("i");
      bar.className = "database-count-bar";
      bar.style.height = highestCount === 0 ? "0%" : Math.max(4, category.count / highestCount * 100) + "%";
      bar.title = category.count + " data " + category.label.toLowerCase();
      const count = document.createElement("small");
      count.className = "database-bar-count";
      count.textContent = String(category.count);
      pair.append(bar, count);
      const label = document.createElement("span");
      label.textContent = category.label;
      group.append(pair, label);
      chart.appendChild(group);
    });
  }

  function applyDatabaseFilters() {
    const query = document.getElementById("databaseSearch").value.trim().toLocaleLowerCase("id");
    const filter = document.getElementById("databaseFilter").value;
    let visibleCount = 0;
    document.querySelectorAll("#databaseRows tr").forEach(function (row) {
      const matchesType = filter === "semua" || row.dataset.type === filter;
      const matchesQuery = query === "" || row.textContent.toLocaleLowerCase("id").includes(query);
      row.hidden = !(matchesType && matchesQuery);
      if (!row.hidden) visibleCount += 1;
    });
    document.getElementById("databaseEmpty").hidden = visibleCount > 0;
    document.getElementById("databaseResultCount").textContent = visibleCount + " dari " + document.querySelectorAll("#databaseRows tr").length + " data ditampilkan.";
  }

  function renderDatabase() {
    const body = document.getElementById("databaseRows");
    const allowed = Boolean(currentUser && currentUser.role === "admin");
    document.getElementById("database").hidden = !allowed;
    document.getElementById("databaseNavLink").hidden = !allowed;
    if (!allowed) {
      body.replaceChildren();
      remoteDatabaseData = [];
      document.getElementById("databaseResultCount").textContent = "Database hanya tersedia untuk Admin.";
      document.getElementById("databaseEmpty").hidden = true;
      return;
    }
    const data = readDatabaseSources();
    body.replaceChildren();
    data.forEach(function (item) {
      const row = document.createElement("tr");
      row.dataset.type = item.type;
      [item.date, item.typeLabel, item.name, item.detail, item.amount, item.status].forEach(function (value, index) {
        const cell = document.createElement("td");
        if (index === 1) {
          const label = document.createElement("span");
          label.className = "database-type-pill";
          label.textContent = value;
          cell.appendChild(label);
        } else if (index === 2) {
          const strong = document.createElement("strong");
          strong.textContent = value;
          cell.appendChild(strong);
        } else {
          cell.textContent = value;
        }
        row.appendChild(cell);
      });
      body.appendChild(row);
    });

    document.getElementById("dbMemberCount").textContent =
  Array.from(document.querySelectorAll("#anggota tbody tr"))
    .filter(function (row) {
      return row.cells.length >= 5;
    })
    .length.toLocaleString("id-ID");
    document.getElementById("dbHarvestCount").textContent = document.querySelectorAll("#panen tbody tr").length.toLocaleString("id-ID");
    document.getElementById("dbSalesCount").textContent = document.querySelectorAll("#penjualan tbody tr").length.toLocaleString("id-ID");
    document.getElementById("dbDistributionCount").textContent = document.querySelectorAll("#distribusi tbody tr").length.toLocaleString("id-ID");
    document.getElementById("dbAidCount").textContent = getAidApplications().length.toLocaleString("id-ID");
    renderDatabaseCharts(data);
    applyDatabaseFilters();
  }

  function addRecord(type, values) {
    if (!canManage()) return;
    const records = readStored(recordStorageKey, []);
    const record = {
      id: type === "penjualan" ? "TRX-" + Date.now().toString().slice(-6) : "AGR-" + Date.now().toString().slice(-6),
      type: type,
      date: formatDate(new Date()),
      name: values[0],
      detail: values[1],
      amount: values[2],
      city: values[1]
    };
    records.push(record);
    writeStored(recordStorageKey, records);
    renderRecords();
    showToast("Data berhasil ditambahkan.");
  }

  function startEditHarvest(button) {
    if (!canManage()) return;
    editingHarvestRow = button.closest("tr");
    recordType.value = "panen";
    setFormLabels();
    document.getElementById("recordName").value = editingHarvestRow.cells[1].textContent.trim();
    document.getElementById("recordDetail").value = editingHarvestRow.cells[2].textContent.trim();
    document.getElementById("recordAmount").value = editingHarvestRow.cells[3].textContent.trim();
    modalBackdrop.classList.add("open");
    document.getElementById("modalTitle").textContent = "Ubah catatan panen";
    document.querySelector("#recordForm .modal-head p").textContent = "Perbarui data panen yang dipilih.";
    document.querySelector("#recordForm [type='submit']").lastChild.textContent = "Simpan perubahan";
    document.getElementById("recordName").focus();
  }

  function stopEditHarvest() {
    editingHarvestRow = null;
    document.getElementById("modalTitle").textContent = "Tambah data";
    document.querySelector("#recordForm .modal-head p").textContent = "Data akan ditambahkan ke tabel pada halaman ini.";
    document.querySelector("#recordForm [type='submit']").lastChild.textContent = "Simpan data";
  }

  function saveHarvestEdit(values) {
    [1, 2, 3].forEach(function (cellIndex, valueIndex) {
      editingHarvestRow.cells[cellIndex].textContent = values[valueIndex];
    });
    if (editingHarvestRow.dataset.seedHarvest) {
      const edits = readStored(harvestEditStorageKey, {});
      edits[editingHarvestRow.dataset.seedHarvest] = values;
      writeStored(harvestEditStorageKey, edits);
    } else {
      const records = readStored(recordStorageKey, []);
      const record = records.find(function (item) { return item.id === editingHarvestRow.dataset.recordId; });
      if (record) {
        record.name = values[0];
        record.detail = values[1];
        record.amount = values[2];
        writeStored(recordStorageKey, records);
      }
    }
    stopEditHarvest();
    renderDatabase();
    showToast("Catatan panen berhasil diperbarui.");
  }



async function loadMembers() {
    const tbody = document.getElementById("membersTableBody");

    if (!tbody) return;
    if (!currentUser || currentUser.role !== "admin") {
      tbody.replaceChildren();
      return;
    }

    tbody.replaceChildren();

    const loadingRow = document.createElement("tr");
    const loadingCell = document.createElement("td");
    loadingCell.colSpan = 6;
    loadingCell.textContent = "Memuat data anggota...";
    loadingRow.appendChild(loadingCell);
    tbody.appendChild(loadingRow);

    try {
        const response = await fetch("/petani", {
            method: "GET",
            headers: {
                "Accept": "application/json"
            },
            credentials: "same-origin"
        });

        const result = await response.json();
        if (!currentUser || currentUser.role !== "admin") {
            tbody.replaceChildren();
            return;
        }

        if (!response.ok || result.status !== "success") {
            throw new Error("Gagal mengambil data anggota.");
        }

        tbody.replaceChildren();

        if (!result.data || result.data.length === 0) {
            const row = document.createElement("tr");
            const cell = document.createElement("td");
            cell.colSpan = 6;
            cell.textContent = "Belum ada data anggota.";
            row.appendChild(cell);
            tbody.appendChild(row);
            renderDatabase();
            return;
        }

        result.data.forEach(function (petani) {
            const row = document.createElement("tr");

            const values = [
                petani.nama_petani,
                "AGR-" + String(petani.id_petani).padStart(4, "0"),
                petani.alamat,
                petani.email || "-",
                petani.no_telepon
            ];

            values.forEach(function (value, index) {
                const cell = document.createElement("td");

                if (index === 0) {
                    const member = document.createElement("div");
                    member.className = "member";

                    const avatar = document.createElement("span");
                    avatar.className = "avatar";
                    avatar.textContent = String(value)
                        .split(/\s+/)
                        .slice(0, 2)
                        .map(function (part) {
                            return part.charAt(0);
                        })
                        .join("")
                        .toUpperCase();

                    const name = document.createElement("strong");
                    name.textContent = value || "-";

                    const details = document.createElement("span");
                    details.appendChild(name);

                    member.append(avatar, details);
                    cell.appendChild(member);
                } else {
                    cell.textContent = value ?? "-";
                }

                row.appendChild(cell);
            });

            // Kolom aksi: tombol hapus
            const actionCell = document.createElement("td");

            const deleteButton = document.createElement("button");
            deleteButton.type = "button";
            deleteButton.textContent = "Hapus";
            deleteButton.className = "secondary-button";

            deleteButton.addEventListener("click", async function () {
                if (!canManage()) {
                    showToast("Hanya Admin yang dapat menghapus anggota.");
                    return;
                }

                const confirmed = confirm(
                    "Apakah kamu yakin ingin menghapus anggota " +
                    petani.nama_petani +
                    "?\n\nAkun dan profil anggota akan dihapus permanen."
                );

                if (!confirmed) return;

                deleteButton.disabled = true;
                deleteButton.textContent = "Menghapus...";

                try {
                    const deleteResponse = await fetch(
                        "/petani/" + encodeURIComponent(petani.id_petani),
                        {
                            method: "DELETE",
                            headers: {
                                "Accept": "application/json"
                            },
                            credentials: "same-origin"
                        }
                    );

                    const deleteResult = await deleteResponse.json();

                    if (!deleteResponse.ok || deleteResult.status !== "success") {
                        throw new Error(
                            deleteResult.messages?.error ||
                            deleteResult.message ||
                            "Anggota gagal dihapus."
                        );
                    }

                    showToast("Anggota berhasil dihapus.");
                    await loadMembers();

                } catch (error) {
                    console.error("Gagal menghapus anggota:", error);
                    showToast(error.message || "Anggota gagal dihapus.");

                    deleteButton.disabled = false;
                    deleteButton.textContent = "Hapus";
                }
            });

            actionCell.appendChild(deleteButton);
            row.appendChild(actionCell);

            tbody.appendChild(row);
        });

        renderDatabase();

    } catch (error) {
        console.error("Gagal memuat anggota:", error);

        tbody.replaceChildren();

        const row = document.createElement("tr");
        const cell = document.createElement("td");
        cell.colSpan = 6;
        cell.textContent = "Gagal memuat data anggota.";
        row.appendChild(cell);
        tbody.appendChild(row);

        showToast("Data anggota gagal dimuat.");
    }
}

async function loadFarmerOptions() {
    const farmerSelect = document.getElementById("recordFarmer");

    if (!currentUser || currentUser.role !== "admin") {
        farmerSelect.replaceChildren();
        return;
    }

    farmerSelect.innerHTML = '<option value="">Memuat data petani...</option>';

    try {
        const response = await fetch("/petani", {
            method: "GET",
            headers: {
                "Accept": "application/json"
            },
            credentials: "same-origin"
        });

        const result = await response.json();
        if (!currentUser || currentUser.role !== "admin") {
            farmerSelect.replaceChildren();
            return;
        }

        if (!response.ok || result.status !== "success") {
            throw new Error("Gagal mengambil data petani.");
        }

        farmerSelect.innerHTML = "";

        if (!result.data || result.data.length === 0) {
            farmerSelect.innerHTML =
                '<option value="">Belum ada data petani</option>';
            return;
        }

        farmerSelect.innerHTML =
            '<option value="">Pilih petani</option>';

        result.data.forEach(function (petani) {
            const option = document.createElement("option");
            option.value = petani.id_petani;
            option.textContent = petani.nama_petani;
            farmerSelect.appendChild(option);
        });

    } catch (error) {
        console.error("Gagal memuat petani:", error);

        farmerSelect.innerHTML =
            '<option value="">Gagal memuat data petani</option>';

        showToast("Data petani gagal dimuat.");
    }
}


async function loadHarvestRecords() {
    const tbody = document.querySelector("#panen tbody");

    try {
        const response = await fetch("/hasil-panen", {
            method: "GET",
            headers: {
                "Accept": "application/json"
            },
            credentials: "same-origin"
        });

        const result = await response.json();

        if (!response.ok || result.status !== "success") {
            throw new Error("Gagal mengambil data hasil panen.");
        }

        // Hapus baris contoh dari HTML
        tbody.innerHTML = "";

        if (!result.data || result.data.length === 0) {
    tbody.innerHTML = `
        <tr>
            <td colspan="7">Belum ada data hasil panen.</td>
        </tr>
    `;
    renderDatabase();
    return;
}

        result.data.forEach(function (panen) {
            const row = document.createElement("tr");

            const tanggal = new Date(panen.tanggal_panen + "T00:00:00")
                .toLocaleDateString("id-ID", {
                    day: "2-digit",
                    month: "short",
                    year: "numeric"
                });

            const values = [
                tanggal,
                currentUser && currentUser.role === "admin" ? panen.nama_petani || "Anggota" : "Anggota",
                panen.nama_komoditas,
                Number(panen.jumlah_kg).toLocaleString("id-ID") + " kg",
                panen.kualitas || "-",
                "Tercatat"
            ];

            values.forEach(function (value) {
                const cell = document.createElement("td");
                cell.textContent = value;
                row.appendChild(cell);
            });

            const actionCell = document.createElement("td");
            actionCell.className = "admin-only";
            actionCell.hidden = true;
            row.appendChild(actionCell);

            tbody.appendChild(row);
        });

        renderDatabase();

    } catch (error) {
        console.error("Gagal memuat hasil panen:", error);
        showToast("Data hasil panen gagal dimuat.");
    }
}

  
function openRecordModal(type) {
    if (!canManage()) return;

    stopEditHarvest();
    form.reset();

    if (type) recordType.value = type;

    setFormLabels();

    if (recordType.value === "panen") {
        loadFarmerOptions();
    }

    modalBackdrop.classList.add("open");

    if (recordType.value !== "panen") {
        document.getElementById("recordName").focus();
    }
}


  function currency(value) {
    return "Rp " + Number(value).toLocaleString("id-ID");
  }

  function findPriceCard(name) {
    return Array.from(document.querySelectorAll(".price-card[data-crop]")).find(function (card) {
      return card.dataset.crop === name;
    });
  }

  function toHex(bytes) {
    return Array.from(bytes).map(function (byte) { return byte.toString(16).padStart(2, "0"); }).join("");
  }

  function fromHex(value) {
    return new Uint8Array(value.match(/.{2}/g).map(function (byte) { return parseInt(byte, 16); }));
  }

  async function hashPassword(password, salt) {
    if (!window.crypto || !window.crypto.subtle) {
      throw new Error("Peramban ini tidak mendukung perlindungan kata sandi. Buka melalui localhost/HTTPS.");
    }
    const actualSalt = salt ? fromHex(salt) : window.crypto.getRandomValues(new Uint8Array(16));
    const key = await window.crypto.subtle.importKey("raw", new TextEncoder().encode(password), "PBKDF2", false, ["deriveBits"]);
    const digest = await window.crypto.subtle.deriveBits({ name: "PBKDF2", salt: actualSalt, iterations: 120000, hash: "SHA-256" }, key, 256);
    return { hash: toHex(new Uint8Array(digest)), salt: toHex(actualSalt) };
  }

  function showRegistration() {
    setAuthMode("register");
    document.getElementById("regName").focus();
  }

  function resetAidUploadPreview(revokeUrl) {
    if (revokeUrl && selectedKtpUrl) URL.revokeObjectURL(selectedKtpUrl);
    selectedKtpFile = null;
    selectedKtpUrl = null;
    document.getElementById("aidKtp").value = "";
    document.getElementById("aidUploadImage").removeAttribute("src");
    document.getElementById("aidUploadPreview").hidden = true;
  }

  async function submitFertilizerApplication(event) {
    event.preventDefault();
    const error = document.getElementById("aidError");
    error.textContent = "";
    if (!currentUser || currentUser.role !== "petani") {
      error.textContent = "Masuk sebagai petani untuk mengirim permohonan.";
      return;
    }
    if (!selectedKtpFile || !selectedKtpUrl) {
      error.textContent = "Foto KTP wajib dipilih untuk mengajukan bantuan.";
      return;
    }
    const formData = new FormData(event.currentTarget);
    const application = {
      id: "BANTUAN-" + Date.now().toString(36).toUpperCase(),
      date: formatDate(new Date()),
      email: currentUser.email,
      name: String(formData.get("name")).trim(),
      city: String(formData.get("city")).trim(),
      phone: String(formData.get("phone")).trim(),
      crop: String(formData.get("crop")).trim(),
      landSize: String(formData.get("landSize")).trim(),
      landStatus: String(formData.get("landStatus")),
      member: String(formData.get("member")),
      active: String(formData.get("active")),
      previousAid: String(formData.get("previousAid")),
      fertilizer: String(formData.get("fertilizer")),
      quantity: String(formData.get("quantity")),
      reason: String(formData.get("reason")).trim(),
      status: "Menunggu konfirmasi",
      adminNote: ""
    };
    try {
      const productsResponse = await fetch("/produk", { headers: { Accept: "application/json" } });
      const products = await productsResponse.json();
      const product = (products.data || []).find(function (item) { return String(item.nama_produk || "").toLowerCase().includes(application.fertilizer.toLowerCase().replace("pupuk ", "")); }) || (products.data || [])[0];
      if (!product) throw new Error("Produk pupuk belum tersedia di database.");
      const response = await fetch("/pengajuan-pupuk", {
        method: "POST",
        headers: { "Content-Type": "application/json", Accept: "application/json" },
        credentials: "same-origin",
        body: JSON.stringify({
          id_produk: Number(product.id_produk),
          luas_lahan: Number(application.landSize),
          komoditas_tanam: application.crop,
          jumlah_diajukan: Number(application.quantity),
          alasan: application.reason,
          tanggal_pengajuan: new Date().toISOString().slice(0, 10)
        })
      });
      const result = await response.json();
      if (!response.ok || result.status !== "success" || !Number(result.id_pengajuan)) throw new Error(result.message || "Gagal menyimpan pengajuan ke database.");
      application.id = "BANTUAN-" + result.id_pengajuan;
      application.idPetani = Number(result.id_petani);
    } catch (problem) {
      error.textContent = "Permohonan tidak dapat disimpan: " + problem.message;
      return;
    }
    ktpDocuments.set(application.id, selectedKtpUrl);
    remoteAidApplications = [application];
    selectedKtpFile = null;
    selectedKtpUrl = null;
    document.getElementById("freeFertilizerForm").reset();
    document.getElementById("aidName").value = currentUser.name;
    document.getElementById("aidError").textContent = "";
    document.getElementById("aidUploadImage").removeAttribute("src");
    document.getElementById("aidUploadPreview").hidden = true;
    await loadAidApplicationsFromDatabase();
    renderAidApplications();
    showToast("Permohonan terkirim dan tersimpan di database.");
  }

  document.querySelectorAll("[data-start]").forEach(function (button) {
    button.addEventListener("click", enterApp);
  });
  document.querySelectorAll("[data-open-auth]").forEach(function (button) {
    button.addEventListener("click", function () { openAuth(button.dataset.openAuth); });
  });
  document.getElementById("openLoginFromApp").addEventListener("click", function () { openAuth("login"); });
  document.getElementById("closeAuth").addEventListener("click", closeAuth);
  document.getElementById("showRegistration").addEventListener("click", showRegistration);
  document.getElementById("backToLogin").addEventListener("click", function () { setAuthMode("login"); });
  document.querySelectorAll(".auth-tab").forEach(function (button) {
    button.addEventListener("click", function () {
      selectedRole = button.dataset.role;
      document.querySelectorAll(".auth-tab").forEach(function (tab) { tab.classList.toggle("active", tab === button); });
      document.getElementById("loginError").textContent = "";
      document.getElementById("authSubtitle").textContent = selectedRole === "admin" ? "Masuk untuk mengelola operasional koperasi." : "Masuk untuk melihat informasi pertanian Anda.";
    });
  });


document.getElementById("loginForm").addEventListener("submit", async function (event) {
  event.preventDefault();

  const email = document.getElementById("loginEmail").value.trim().toLowerCase();
  const password = document.getElementById("loginPassword").value;
  const error = document.getElementById("loginError");

  error.textContent = "";

  try {
    const response = await fetch("/login", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "Accept": "application/json"
      },
      credentials: "same-origin",
      body: JSON.stringify({
        email: email,
        password: password
      })
    });

    const result = await response.json();

    if (!response.ok || result.status !== "success") {
      error.textContent = result.message || "Login gagal.";
      return;
    }

    const user = result.user;

    if (user.role !== "admin" && user.role !== "petani") {
      error.textContent = "Role akun tidak dikenali.";
      return;
    }

    if (selectedRole !== user.role) {
      error.textContent = "Silakan pilih tab " +
        (user.role === "admin" ? "Admin." : "Petani.");
      return;
    }

    setRole(user.role, user.nama, user.email);

  } catch (problem) {
    error.textContent = "Tidak dapat terhubung ke server. Periksa koneksi localhost.";
    console.error(problem);
  }
});



document.getElementById("registrationForm").addEventListener("submit", async function (event) {
  event.preventDefault();

  const formData = new FormData(event.currentTarget);

  const values = {
    nama: String(formData.get("name")).trim(),
    alamat: String(formData.get("city")).trim(),
    no_telepon: String(formData.get("phone")).trim(),
    email: String(formData.get("email")).trim().toLowerCase(),
    password: String(formData.get("password"))
  };

  const error = document.getElementById("registrationError");
  error.textContent = "";

  try {
    const response = await fetch("/register", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "Accept": "application/json"
      },
      credentials: "same-origin",
      body: JSON.stringify(values)
    });

    const result = await response.json();

    if (!response.ok || result.status !== "success") {
      error.textContent = result.message || "Pendaftaran gagal.";
      return;
    }

    document.getElementById("registrationForm").reset();

    const loginEmail = document.getElementById("loginEmail");
    if (loginEmail) {
      loginEmail.value = values.email;
    }

    error.textContent = "Pendaftaran berhasil. Silakan masuk menggunakan akun kamu.";

  } catch (problem) {
    error.textContent = "Tidak dapat terhubung ke server. Periksa koneksi localhost.";
    console.error(problem);
  }
});


  document.getElementById("aidKtp").addEventListener("change", function (event) {
    const file = event.target.files && event.target.files[0];
    document.getElementById("aidError").textContent = "";
    if (selectedKtpUrl) URL.revokeObjectURL(selectedKtpUrl);
    selectedKtpFile = null;
    selectedKtpUrl = null;
    document.getElementById("aidUploadPreview").hidden = true;
    document.getElementById("aidUploadImage").removeAttribute("src");
    if (!file) return;
    if (file.type !== "image/jpeg" && file.type !== "image/png") {
      document.getElementById("aidError").textContent = "Format foto harus JPG atau PNG.";
      event.target.value = "";
      return;
    }
    if (file.size > 5 * 1024 * 1024) {
      document.getElementById("aidError").textContent = "Ukuran foto maksimal 5 MB.";
      event.target.value = "";
      return;
    }
    selectedKtpFile = file;
    selectedKtpUrl = URL.createObjectURL(file);
    document.getElementById("aidUploadImage").src = selectedKtpUrl;
    document.getElementById("aidUploadPreview").hidden = false;
  });
  document.getElementById("freeFertilizerForm").addEventListener("submit", submitFertilizerApplication);
  document.getElementById("aidAdminRows").addEventListener("click", function (event) {
    const button = event.target.closest("[data-review-aid]");
    if (button) openAidReview(button.dataset.reviewAid);
  });
  document.getElementById("approveAidButton").addEventListener("click", function () { decideAidApplication("Disetujui"); });
  document.getElementById("rejectAidButton").addEventListener("click", function () { decideAidApplication("Ditolak"); });
  document.getElementById("closeAidReview").addEventListener("click", closeAidReview);
  document.getElementById("aidReviewBackdrop").addEventListener("click", function (event) {
    if (event.target === event.currentTarget) closeAidReview();
  });

  document.getElementById("profileMiniButton").addEventListener("click", openProfile);
  document.getElementById("closeProfile").addEventListener("click", closeProfile);
  document.getElementById("profileBackdrop").addEventListener("click", function (event) {
    if (event.target === event.currentTarget) closeProfile();
  });

  document.getElementById("profileForm").addEventListener("submit", async function (event) {
    event.preventDefault();
    const error = document.getElementById("profileError");
    error.textContent = "";
    const values = {
      nama: document.getElementById("profileFullName").value.trim(),
      email: document.getElementById("profileEmail").value.trim().toLowerCase(),
      alamat: document.getElementById("profileAddress").value.trim(),
      no_telepon: document.getElementById("profilePhone").value.trim(),
      deskripsi: document.getElementById("profileDescription").value.trim()
    };

    try {
      const response = await fetch("/profile/me", {
        method: "PUT",
        headers: { "Content-Type": "application/json", "Accept": "application/json" },
        credentials: "same-origin",
        body: JSON.stringify(values)
      });
      const result = await response.json();
      if (!response.ok || result.status !== "success") {
        error.textContent = result.message || "Profil gagal diperbarui.";
        return;
      }
      currentUser.name = values.nama;
      currentUser.email = values.email;
      setRole("petani", values.nama, values.email);
      closeProfile();
      showToast(result.message);
    } catch (problem) {
      error.textContent = "Tidak dapat terhubung ke server.";
      console.error(problem);
    }
  });

  document.getElementById("deleteAccountButton").addEventListener("click", async function () {
    if (!window.confirm("Hapus akun dan profil petani ini secara permanen? Tindakan ini tidak dapat dibatalkan.")) {
      return;
    }

    try {
      const response = await fetch("/account/me", {
        method: "DELETE",
        headers: { "Accept": "application/json" },
        credentials: "same-origin"
      });
      const result = await response.json();
      if (!response.ok || result.status !== "success") {
        document.getElementById("profileError").textContent = result.message || "Akun gagal dihapus.";
        return;
      }
      closeProfile();
      setGuest();
      window.location.hash = "";
      window.scrollTo(0, 0);
      showToast(result.message);
    } catch (problem) {
      document.getElementById("profileError").textContent = "Tidak dapat menghapus akun.";
      console.error(problem);
    }
  });


document.getElementById("logoutButton").addEventListener("click", async function () {
  try {
    const response = await fetch("/logout", {
      method: "POST",
      headers: {
        "Accept": "application/json"
      },
      credentials: "same-origin"
    });

    const result = await response.json();

    if (!response.ok || result.status !== "success") {
      showToast(result.message || "Logout gagal.");
      return;
    }

    sessionStorage.removeItem("agrohub.session.v1");
    resetAidUploadPreview(true);
    setGuest();
    closeAuth();
    closeAidReview();

    showToast("Anda telah keluar.");

  } catch (problem) {
    showToast("Tidak dapat terhubung ke server.");
    console.error(problem);
  }
});


  document.querySelectorAll(".nav-link").forEach(function (link) {
    link.addEventListener("click", function () {
      document.querySelectorAll(".nav-link").forEach(function (item) { item.classList.remove("active"); });
      link.classList.add("active");
      const navGroup = link.closest(".nav-group");
      if (navGroup) navGroup.open = false;
      sidebar.classList.remove("open");
    });
  });
  document.getElementById("menuToggle").addEventListener("click", function () {
    sidebar.classList.toggle("open");
  });
  document.querySelectorAll("[data-toast]").forEach(function (button) {
    button.addEventListener("click", function () { showToast(button.dataset.toast); });
  });
  document.getElementById("notificationButton").addEventListener("click", function () {
    showToast("Anda tidak memiliki notifikasi baru.");
  });

  document.getElementById("addRecordButton").addEventListener("click", function () {
    openRecordModal();
  });
  document.getElementById("databaseAddButton").addEventListener("click", function () {
    openRecordModal(document.getElementById("databaseRecordType").value);
  });
  document.querySelectorAll("[data-open-modal]").forEach(function (button) {
    button.addEventListener("click", function () {
      openRecordModal(button.dataset.openModal);
    });
  });
  document.getElementById("panen").addEventListener("click", function (event) {
    const button = event.target.closest("[data-edit-harvest]");
    if (button) startEditHarvest(button);
  });
  document.getElementById("editPricesButton").addEventListener("click", function () {
    if (!canManage()) return;
    const crop = document.getElementById("priceCrop").value;
    const card = findPriceCard(crop);
    if (!card) { showToast("Data harga komoditas belum tersedia."); return; }
    document.getElementById("priceAmount").value = Number(card.querySelector(".price-value").textContent.replace(/[^\d]/g, ""));
    priceModalBackdrop.classList.add("open");
  });
  document.getElementById("priceCrop").addEventListener("change", function (event) {
    const card = findPriceCard(event.target.value);
    if (card) document.getElementById("priceAmount").value = Number(card.querySelector(".price-value").textContent.replace(/[^\d]/g, ""));
  });
  document.getElementById("priceForm").addEventListener("submit", async function (event) {
    event.preventDefault();
    if (!canManage()) return;
    const crop = document.getElementById("priceCrop").value;
    const amount = Number(document.getElementById("priceAmount").value);
    const response = await fetch("/harga-komoditas", { headers: { Accept: "application/json" }, credentials: "same-origin" });
    const result = await response.json();
    const item = (result.data || []).find(function (row) { return String(row.nama_komoditas).toLowerCase() === crop.toLowerCase(); });
    if (!item) { showToast("Komoditas belum tersedia di database."); return; }
    const update = await fetch("/harga-komoditas/" + item.id_harga, { method: "PUT", headers: { "Content-Type": "application/json", Accept: "application/json" }, credentials: "same-origin", body: JSON.stringify({ nama_komoditas: item.nama_komoditas, harga_per_kg: amount, satuan: item.satuan || "kg", keterangan: item.keterangan || "" }) });
    if (!update.ok) { showToast("Harga gagal diperbarui di database."); return; }
    await loadPricesFromDatabase();
    priceModalBackdrop.classList.remove("open");
    showToast("Harga komoditas berhasil diperbarui.");
  });

  recordType.addEventListener("change", setFormLabels);
  document.getElementById("closeModal").addEventListener("click", function () { modalBackdrop.classList.remove("open"); stopEditHarvest(); });
  document.getElementById("cancelModal").addEventListener("click", function () { modalBackdrop.classList.remove("open"); stopEditHarvest(); });
  document.getElementById("closePriceModal").addEventListener("click", function () { priceModalBackdrop.classList.remove("open"); });
  document.getElementById("cancelPriceModal").addEventListener("click", function () { priceModalBackdrop.classList.remove("open"); });
  [modalBackdrop, priceModalBackdrop].forEach(function (backdrop) {
    backdrop.addEventListener("click", function (event) {
      if (event.target === backdrop) backdrop.classList.remove("open");
    });
  });
  document.addEventListener("keydown", function (event) {
    if (event.key === "Escape") {
      closeAuth();
      modalBackdrop.classList.remove("open");
      priceModalBackdrop.classList.remove("open");
      stopEditHarvest();
      closeAidReview();
    }
  });

 form.addEventListener("submit", async function (event) {
    event.preventDefault();

    if (!canManage()) return;

    // Proses khusus untuk menambahkan hasil panen ke MySQL
    if (recordType.value === "panen" && !editingHarvestRow) {
        const idPetani = document.getElementById("recordFarmer").value;
        const komoditas = document.getElementById("recordDetail").value.trim();
        const jumlahInput = document.getElementById("recordAmount").value.trim();
        const tanggalPanen = document.getElementById("harvestDate").value;

        const jumlahKg = parseHarvestKilograms(jumlahInput);

        if (!idPetani || !komoditas || !tanggalPanen || jumlahKg === null || jumlahKg <= 0) {
            showToast("Lengkapi semua data hasil panen dengan benar.");
            return;
        }

        try {
            const response = await fetch("/hasil-panen", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json"
                },
                credentials: "same-origin",
                body: JSON.stringify({
                    id_petani: Number(idPetani),
                    nama_komoditas: komoditas,
                    jumlah_kg: jumlahKg,
                    tanggal_panen: tanggalPanen
                })
            });

            const result = await response.json();

            if (!response.ok || result.status !== "success") {
                console.error("Gagal menyimpan:", result);
                showToast("Gagal menyimpan hasil panen ke database.");
                return;
            }

            form.reset();
            setFormLabels();
            modalBackdrop.classList.remove("open");

            showToast("Hasil panen berhasil disimpan ke MySQL.");

            // Muat ulang data dari database
            await loadHarvestRecords();

        } catch (error) {
            console.error("Kesalahan:", error);
            showToast("Tidak dapat terhubung ke server.");
        }

        return;
    }

        // Proses khusus untuk menambahkan anggota melalui Admin ke MySQL
    if (recordType.value === "anggota" && !editingHarvestRow) {
        const dataAnggota = {
            nama: document.getElementById("recordName").value.trim(),
            email: document.getElementById("memberEmail").value.trim().toLowerCase(),
            password: document.getElementById("memberPassword").value,
            alamat: document.getElementById("memberAddress").value.trim(),
            no_telepon: document.getElementById("memberPhone").value.trim()
        };

        if (
            !dataAnggota.nama ||
            !dataAnggota.email ||
            !dataAnggota.password ||
            !dataAnggota.alamat ||
            !dataAnggota.no_telepon
        ) {
            showToast("Lengkapi semua data anggota.");
            return;
        }

        try {
            const response = await fetch("/admin/anggota", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json"
                },
                credentials: "same-origin",
                body: JSON.stringify(dataAnggota)
            });

            const result = await response.json();

            if (!response.ok || result.status !== "success") {
                console.error("Gagal menambahkan anggota:", result);

                const pesanError = result.errors
                    ? Object.values(result.errors).join(" ")
                    : result.message;

                showToast(pesanError || "Gagal menambahkan anggota.");
                return;
            }

            form.reset();
            setFormLabels();
            modalBackdrop.classList.remove("open");

            await loadMembers();

            showToast("Anggota berhasil ditambahkan ke MySQL.");

        } catch (error) {
            console.error("Kesalahan:", error);
            showToast("Tidak dapat terhubung ke server.");
        }

        return;
    }

    if (recordType.value === "penjualan" && !editingHarvestRow) {
        const buyer = document.getElementById("recordName").value.trim();
        const product = document.getElementById("recordDetail").value.trim();
        const quantityKg = Number(document.getElementById("recordAmount").value.replace(/[^0-9.,]/g, "").replace(/\./g, "").replace(",", "."));
        if (!buyer || !product || !quantityKg) { showToast("Lengkapi pembeli, produk, dan jumlah kilogram."); return; }
        try {
            const priceResponse = await fetch("/harga-komoditas", { headers: { Accept: "application/json" } });
            const priceResult = await priceResponse.json();
            const productName = product.toLowerCase().trim();
            const priceItem = (priceResult.data || []).find(function (item) {
              const databaseName = String(item.nama_komoditas || item.komoditas || "").toLowerCase().trim();
              return databaseName === productName || databaseName.includes(productName) || productName.includes(databaseName);
            });
            const pricePerKg = Number(priceItem && (priceItem.harga || priceItem.harga_per_kg));
            if (!pricePerKg) { showToast("Harga komoditas belum tersedia di database."); return; }
            const total = quantityKg * pricePerKg;
            const harvestResponse = await fetch("/hasil-panen", { headers: { Accept: "application/json" }, credentials: "same-origin" });
            const harvestResult = await harvestResponse.json();
            if (!harvestResponse.ok || harvestResult.status !== "success" || !Array.isArray(harvestResult.data)) throw new Error("Data hasil panen gagal dimuat.");
            const harvests = harvestResult.data || [];
            const matchingHarvests = harvests.filter(function (item) {
              const harvestName = String(item.nama_komoditas || "").toLowerCase().trim();
              return harvestName === productName || harvestName.includes(productName) || productName.includes(harvestName);
            });
            if (!matchingHarvests.length) { showToast("Hasil panen untuk komoditas " + product + " belum tersedia."); return; }
            const salesResponse = await fetch("/penjualan", { headers: { Accept: "application/json" }, credentials: "same-origin" });
            const salesResult = await salesResponse.json();
            if (!salesResponse.ok || salesResult.status !== "success" || !Array.isArray(salesResult.data)) throw new Error("Data penjualan gagal dimuat.");
            let harvest = null;
            let maximumAvailable = 0;
            matchingHarvests.some(function (item) {
              const harvestedKg = Number(item.jumlah_kg);
              const soldKg = salesResult.data.filter(function (sale) { return String(sale.id_panen) === String(item.id_panen); })
                .reduce(function (sum, sale) { return sum + Number(sale.jumlah_kg || 0); }, 0);
              const availableKg = Math.max(0, harvestedKg - soldKg);
              maximumAvailable = Math.max(maximumAvailable, availableKg);
              if (quantityKg <= availableKg) {
                harvest = item;
                return true;
              }
              return false;
            });
            if (!harvest) {
              showToast("Jumlah penjualan melebihi sisa hasil panen. Tersedia: " + maximumAvailable.toLocaleString("id-ID") + " kg.");
              return;
            }
            const response = await fetch("/penjualan", { method: "POST", headers: { "Content-Type": "application/json", Accept: "application/json" }, credentials: "same-origin", body: JSON.stringify({ id_panen: Number(harvest.id_panen), tanggal_penjualan: new Date().toISOString().slice(0, 10), jumlah_kg: quantityKg, harga_per_kg: pricePerKg, total_harga: total, status: "Selesai", keterangan: buyer + " - " + product }) });
            const result = await response.json();
            if (!response.ok || result.status !== "success") {
              const quantityError = result.messages && result.messages.jumlah_kg;
              showToast(quantityError || result.message || "Gagal menyimpan penjualan ke database.");
              return;
            }
            form.reset(); setFormLabels(); modalBackdrop.classList.remove("open");
            await loadSalesAndDistribution();
            showToast("Penjualan berhasil disimpan ke database.");
        } catch (error) { console.error(error); showToast("Tidak dapat terhubung ke server."); }
        return;
    }

    if (recordType.value === "distribusi" && !editingHarvestRow) {
      const recipient = document.getElementById("recordName").value.trim();
      const productName = document.getElementById("recordDetail").value.trim();
      const quantity = Number(document.getElementById("recordAmount").value.replace(/[^0-9]/g, ""));
      if (!recipient || !productName || !quantity) { showToast("Lengkapi penerima, produk, dan jumlah distribusi."); return; }
      try {
        const [farmersResponse, productsResponse] = await Promise.all([fetch("/petani", { headers: { Accept: "application/json" }, credentials: "same-origin" }), fetch("/produk", { headers: { Accept: "application/json" } })]);
        const farmers = await farmersResponse.json(); const products = await productsResponse.json();
        const farmer = (farmers.data || []).find(function (item) { return String(item.nama_petani || "").toLowerCase().includes(recipient.toLowerCase()); });
        const normalizedProduct = productName.toLowerCase().replace(/[^a-z0-9]/g, "");
        const product = (products.data || []).find(function (item) {
          const databaseProduct = String(item.nama_produk || "").toLowerCase().replace(/[^a-z0-9]/g, "");
          return databaseProduct.includes(normalizedProduct) || normalizedProduct.includes(databaseProduct) || databaseProduct.slice(0, 10) === normalizedProduct.slice(0, 10);
        });
        if (!farmer || !product) { showToast("Petani atau produk belum tersedia di database."); return; }
        const response = await fetch("/distribusi-saprotan", { method: "POST", headers: { "Content-Type": "application/json", Accept: "application/json" }, credentials: "same-origin", body: JSON.stringify({ id_petani: Number(farmer.id_petani), id_produk: Number(product.id_produk), jumlah: quantity, tanggal_distribusi: new Date().toISOString().slice(0, 10), status: "Menunggu", keterangan: "Dicatat melalui web" }) });
        const result = await response.json();
        if (!response.ok || result.status !== "success") { showToast(result.message || "Gagal menyimpan distribusi."); return; }
        form.reset(); setFormLabels(); modalBackdrop.classList.remove("open"); await loadSalesAndDistribution(); showToast("Distribusi berhasil disimpan ke database.");
      } catch (error) { console.error(error); showToast("Tidak dapat terhubung ke server."); }
      return;
    }

    // Proses lama untuk jenis data selain hasil panen
    const values = [
        document.getElementById("recordName").value.trim(),
        document.getElementById("recordDetail").value.trim(),
        document.getElementById("recordAmount").value.trim()
    ];

    if (values.some(function (value) { return !value; })) return;

    if (editingHarvestRow && parseHarvestKilograms(values[2]) === null) {
        showToast("Jumlah panen harus memakai satuan kg atau ton.");
        return;
    }

    if (editingHarvestRow) {
        saveHarvestEdit(values);
    } else {
        addRecord(recordType.value, values);
    }

    form.reset();
    setFormLabels();
    modalBackdrop.classList.remove("open");
});

  document.getElementById("globalSearch").addEventListener("input", function (event) {
    const query = event.target.value.trim().toLocaleLowerCase("id");

    document.querySelectorAll("[data-searchable] tbody tr, [data-searchable] > article").forEach(function (item) {
        item.hidden = query !== "" && !item.textContent.toLocaleLowerCase("id").includes(query);
    });
});

// Event pencarian database
document.getElementById("databaseSearch").addEventListener("input", applyDatabaseFilters);

// Event filter kategori database
document.getElementById("databaseFilter").addEventListener("change", applyDatabaseFilters);

// Tombol unduh database CSV
document.getElementById("downloadDatabase").addEventListener("click", function () {
    if (!canManage()) return;

    const rows = Array.from(document.querySelectorAll("#databaseRows tr"))
        .filter(function (row) {
            return !row.hidden;
        });

    const csvRows = [
        ["Tanggal", "Jenis data", "Nama / komoditas", "Rincian", "Jumlah / nilai", "Status"]
    ];

    rows.forEach(function (row) {
        csvRows.push(
            Array.from(row.cells).map(function (cell) {
                return cell.textContent.trim();
            })
        );
    });

    const csv = csvRows.map(function (row) {
        return row.map(function (cell) {
            return '"' + cell.replace(/"/g, '""') + '"';
        }).join(",");
    }).join("\r\n");

    const blob = new Blob(["\uFEFF" + csv], {
        type: "text/csv;charset=utf-8"
    });

    const url = URL.createObjectURL(blob);
    const link = document.createElement("a");

    link.href = url;
    link.download = "database-agrohub.csv";
    link.click();

    URL.revokeObjectURL(url);
    showToast(rows.length + " baris data diekspor.");
});
  document.getElementById("downloadReport").addEventListener("click", function () {
    const period = getReportPeriod();
    const reportValue = function (field) {
      const node = document.querySelector('[data-report-field="' + field + '"]');
      return node ? node.textContent.trim() : "Tidak tersedia";
    };
    const csv = [
      ["Laporan AGROHUB - " + period.label],
      ["Total penjualan", reportValue("sales")],
      ["Pembayaran ke anggota", reportValue("payments")],
      ["Biaya operasional", reportValue("costs")],
      ["Sisa hasil usaha sementara", reportValue("shu")],
      ["Volume panen periode ini", reportValue("harvest")],
      ["Perubahan volume panen", document.getElementById("reportHarvestComparison").textContent.trim()],
      ["Transaksi periode ini", reportValue("transactions")],
      ["Anggota aktif menyetor", reportValue("active-members")]
    ].map(function (row) { return row.map(function (cell) { return '"' + cell.replace(/"/g, '""') + '"'; }).join(","); }).join("\r\n");
    const blob = new Blob(["\uFEFF" + csv], { type: "text/csv;charset=utf-8" });
    const url = URL.createObjectURL(blob);
    const link = document.createElement("a");
    link.href = url;
    link.download = "laporan-agrohub-" + period.key + ".csv";
    link.click();
    URL.revokeObjectURL(url);
    showToast("Laporan berhasil diunduh.");
  });

  async function checkLoginSession() {
    setGuest();

    try {
      const response = await fetch("/me", {
        method: "GET",
        headers: {
          "Accept": "application/json"
        },
        credentials: "same-origin"
      });

      const result = await response.json();

    if (response.ok && result.status === "success") {
    const user = result.user;
    setRole(user.role, user.nama, user.email);
}

await loadHarvestRecords();

    } catch (error) {
      console.error("Gagal memeriksa sesi login:", error);
    }
  }

  checkLoginSession();
  updateWelcome("");
  document.getElementById("salesChartPeriod").addEventListener("change", function (event) {
    renderSalesChart(dashboardSalesRecords, Number(event.currentTarget.value));
  });
  window.setInterval(function () {
    updateWelcome(currentUser ? currentUser.name : "");
  }, 60_000);
  renderRecords();
  loadSalesAndDistribution();
  loadDatabaseSources();
  migrateLocalSales();
  loadDashboardSummary();
  loadRecentActivities();
  loadPricesFromDatabase();
  loadProductsFromDatabase();
  loadAidApplicationsFromDatabase();
  if ("IntersectionObserver" in window) {
    const observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        document.querySelectorAll(".nav-link").forEach(function (link) {
          link.classList.toggle("active", link.getAttribute("href") === "#" + entry.target.id);
        });
      });
    }, { rootMargin: "-25% 0px -65% 0px" });
    document.querySelectorAll("main section[id]").forEach(function (section) { observer.observe(section); });
  }

// NONAKTIFKAN AKUN PETANI
const deactivateButton = document.getElementById("deactivateAccountButton");

if (deactivateButton) {
    deactivateButton.addEventListener("click", async function () {
        const password = prompt(
            "Masukkan kata sandi akun Anda untuk menonaktifkan akun:"
        );

        if (password === null) return;

        if (!password.trim()) {
            alert("Kata sandi wajib diisi.");
            return;
        }

        const konfirmasi = confirm(
            "Apakah Anda yakin ingin menonaktifkan akun? Anda tidak dapat login kembali dan riwayat data tetap tersimpan."
        );

        if (!konfirmasi) return;

        try {
            deactivateButton.disabled = true;

            const response = await fetch("/akun/nonaktifkan", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({ password: password })
            });

            const result = await response.json();

            if (!response.ok) {
                alert(result.message || "Gagal menonaktifkan akun.");
                return;
            }

            alert(result.message);

            window.location.reload();

        } catch (error) {
            console.error("Gagal menonaktifkan akun:", error);
            alert("Terjadi kesalahan saat menghubungi server.");
        } finally {
            deactivateButton.disabled = false;
        }
    });
}

}());
