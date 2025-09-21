<?php

  include '../Final_Presentasi/backend/db/db.php';

  if (isset($_POST['update_status'])) {
    $id_laporan = $_POST['id_laporan'] ?? '';
    $status = $_POST['status'] ?? '';

    $allowed = ['Belum diproses', 'Diproses', 'Selesai'];

if (!empty($id_laporan) && in_array($status, $allowed)) {
    $stmt = $conn->prepare("UPDATE Laporan SET Status_laporan = ? WHERE Laporan_ID = ?");
    $stmt->bind_param("ss", $status, $id_laporan);
    $stmt->execute();
    $stmt->close();
} else {
    echo "Input tidak valid!";
    exit();
}


    header("Location: ../Final_Presentasi/datalaporan2.php");
    exit();
}

$query = mysqli_query($conn, "SELECT L.*, P.Nama, P.Email 
        FROM Laporan L 
        JOIN Pengguna P ON L.User_ID = P.User_ID
        ORDER BY L.Tanggal_kejadian DESC");
 
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin - Data Laporan Warga</title>
    <link rel="stylesheet" href="datalaporan.css">
</head>
<body>
    <div class="container">
        <nav>
            <div class="eca">
                <img src="logo.jpg" alt="Logo">
                <h5 style="color: white;">Sahabat Warga</h5>
            </div>
            <ul id="menu-list">
                <li><a style="color: black;" href="datalaporan.html">Data Laporan</a></li>
                <li><a href="rasiopelaporan.html">Rasio Pelaporan</a></li>
            </ul>
        </nav>

        <div class="content">
            <header>
                <div class="logo">
                    <img src="logo.jpg" alt="Logo">
                    <span>Sahabat Warga</span>
                </div>
                <div class="search-bar">
                    <input type="search" placeholder="Cari laporan...">
                </div>
            </header>

            <main>
                <h2 style="margin-bottom: 20px;">Data Laporan Pengguna</h2>

                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Tanggal Kejadian</th>
                            <th>waktu kejadian</th>
                            <th>jenis masalah</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                      <?php
                while ($row = mysqli_fetch_assoc($query)) {
                  echo "<tr class='border-b'>";
                  echo "<td class='p-2 text-center border border-gray-300'>{$row['Nama']}</td>";
                  echo "<td class='p-2 text-center border border-gray-300'>{$row['Email']}</td>";
                  echo "<td class='p-2 text-center border border-gray-300'>{$row['Tanggal_kejadian']}</td>";
                  echo "<td class='p-2 text-center border border-gray-300'>{$row['Waktu_kejadian']}</td>";
                  echo "<td class='p-2 text-center border border-gray-300'>{$row['Jenis_masalah']}</td>";

                  echo "<td class='p-2 text-center border border-gray-300'>
                          <form method='POST' action=''>
                            <input type='hidden' name='id_laporan' value='{$row['Laporan_ID']}'>
                            <select name='status' class='border rounded p-1'>
                              <option value='Belum diproses' " . ($row['Status_laporan'] == 'Belum diproses' ? 'selected' : '') . ">Belum diproses</option>
                              <option value='Diproses' " . ($row['Status_laporan'] == 'Diproses' ? 'selected' : '') . ">Diproses</option>
                              <option value='Selesai' " . ($row['Status_laporan'] == 'Selesai' ? 'selected' : '') . ">Selesai</option>
                            </select>
                            <button
                              type='submit'
                              name='update_status'
                              class='bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 ml-2'
                            >
                              Update
                            </button>
                          </form>
                        </td>";
                  echo "</tr>";
                }
              ?>
                    </tbody>
                </table>
            </main>
        </div>    
    </div>

    <!-- <script>
    document.addEventListener("DOMContentLoaded", () => {
      fetch("backend/admin/get_all_laporan.php")
        .then(res => res.json())
        .then(data => {
          const tbody = document.getElementById("laporan-admin-body");
          tbody.innerHTML = "";
          data.forEach((laporan, index) => {
            const tr = document.createElement("tr");
            tr.innerHTML = `
              <td>${index + 1}</td>
              <td>${laporan.Nama}</td>
              <td>${laporan.Email}</td>
              <td>${laporan.Jenis_masalah}</td>
              <td>${laporan.Deskripsi}</td>
              <td>${laporan.Tanggal_kejadian}</td>
              <td>${laporan.Waktu_kejadian}</td>
              <td>
                <select data-id="${laporan.Laporan_ID}">
                  <option value="Menunggu" ${laporan.Status_laporan === "Menunggu" ? "selected" : ""}>Menunggu</option>
                  <option value="Diproses" ${laporan.Status_laporan === "Diproses" ? "selected" : ""}>Diproses</option>
                  <option value="Selesai" ${laporan.Status_laporan === "Selesai" ? "selected" : ""}>Selesai</option>
                </select>
              </td>
            `;
            tbody.appendChild(tr);

            const select = tr.querySelector("select");
            select.addEventListener("change", function () {
              const newStatus = this.value;
              const laporanId = this.dataset.id;

              fetch("backend/admin/update_status.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
              })
                .then(res => res.json())
                .then(result => {
                  alert(result.message || "Status berhasil diperbarui.");
                })
                .catch(err => {
                });
            });
          });

      //     document.querySelectorAll("select").forEach(select => {
      //     select.addEventListener("change", function () {
      //       const laporanId = this.dataset.id;

      //       fetch("backend/laporan/update_status.php", {
      //         method: "POST",
      //         headers: {
      //           "Content-Type": "application/x-www-form-urlencoded",
      //         },
      //       })
      //         .then((res) => res.json())
      //         .then((data) => {
      //           if (data.message) {
      //             alert("Status berhasil diperbarui");
      //           } else {
      //             console.error(data);
      //           }
      //         })
      //         .catch((err) => {
      //           console.error(err);
      //         });
      //     });
      //   });
      // });
        })
        .catch(err => {
          console.error("Gagal memuat data laporan:", err);
        });
    });
    </script> -->
</body>
</html>
