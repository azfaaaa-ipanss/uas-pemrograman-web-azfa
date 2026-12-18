<?php
// TODO: hapus pengeluaran milik sendiri
// Penting: cek kepemilikan di query, supaya anak tidak bisa menghapus data orang lain
//   DELETE FROM pengeluaran WHERE id = ? AND user_id = ?
// Setelah itu redirect ke ./?page=pengeluaran
