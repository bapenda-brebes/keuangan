-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 06 Mar 2022 pada 05.38
-- Versi server: 10.4.6-MariaDB
-- Versi PHP: 7.3.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `keuanganbapenda`
--

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `carihakakses`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `carihakakses` (
`nourut` int(11)
,`kdkegiatan` varchar(255)
,`kegiatan` varchar(255)
,`kdsubkegiatan` varchar(255)
,`subkegiatan` varchar(255)
,`kdbelanja` varchar(255)
,`belanja` varchar(255)
,`kdgabungan` varchar(255)
,`tahun` char(4)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `cariuangsts2`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `cariuangsts2` (
`tahun` char(4)
,`jmlharga` bigint(20)
,`ppn` int(11)
,`pph` int(11)
,`jenispph` varchar(255)
,`kodegabungana2` varchar(50)
,`peruntukan` char(2)
,`keperluan` text
,`nomora2` char(5)
,`jenisbelanja` char(1)
,`kodebagian` char(2)
,`tglvalidasi` date
,`status` char(20)
,`kdgabungan` varchar(50)
,`kdsubkegiatan` varchar(50)
,`uang` int(11)
);

-- --------------------------------------------------------

--
-- Struktur dari tabel `eps_modul`
--

CREATE TABLE `eps_modul` (
  `kode_modul` int(4) NOT NULL,
  `nama_modul` varchar(50) NOT NULL,
  `url_seo` varchar(50) NOT NULL,
  `folder` varchar(50) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Dumping data untuk tabel `eps_modul`
--

INSERT INTO `eps_modul` (`kode_modul`, `nama_modul`, `url_seo`, `folder`) VALUES
(1, 'SPPD', 'sppd', 'mod_sppd'),
(2, 'Keuangan', 'keuangan', 'mod_keuangan');

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `gab_rinciana2_dan_a2`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `gab_rinciana2_dan_a2` (
`nourut` int(11)
,`kode_user` char(5)
,`tahun` char(4)
,`kdkegiatan` varchar(50)
,`kdsubkegiatan` varchar(50)
,`kdbelanja` varchar(50)
,`kdgabungan` varchar(50)
,`volume` int(11)
,`satuan` varchar(20)
,`harga` bigint(20)
,`jmlharga` bigint(20)
,`ppn` int(11)
,`pph` int(11)
,`daerah` int(11)
,`lainnya` int(11)
,`pembayaran` varchar(255)
,`kodegabungana2` varchar(50)
,`jenispph` varchar(255)
,`tglvalidasi` date
,`status` char(20)
,`kodebagian` char(2)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `hasilhakakses`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `hasilhakakses` (
`username` varchar(45)
,`kdsubkegiatan` varchar(255)
,`kdbelanja` varchar(255)
,`belanja` varchar(255)
,`tahun` char(4)
,`kode_user` char(10)
,`nourut` int(10)
,`kdkegiatan` varchar(255)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `jenisgu`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `jenisgu` (
`nourut` int(11)
,`tahun` char(4)
,`nomora2` char(5)
,`peruntukan` char(2)
,`keperluan` text
,`penerima` varchar(50)
,`jenisbelanja` char(1)
,`kodebagian` char(2)
,`kodegabungana2` varchar(50)
,`tglvalidasi` date
,`status` char(20)
,`jmlharga` bigint(20)
,`ppn` int(11)
,`pph` int(11)
,`daerah` int(11)
,`jenispph` varchar(255)
,`kdgabungan` varchar(50)
,`belanja` varchar(255)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `jenisgu2`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `jenisgu2` (
`nourut` int(11)
,`tahun` char(4)
,`nomora2` char(5)
,`peruntukan` char(2)
,`keperluan` text
,`penerima` varchar(50)
,`jenisbelanja` char(1)
,`kodebagian` char(2)
,`kodegabungana2` varchar(50)
,`tglvalidasi` date
,`status` char(20)
,`jmlharga` bigint(20)
,`ppn` int(11)
,`pph` int(11)
,`daerah` int(11)
,`jenispph` varchar(255)
,`kdgabungan` varchar(50)
,`kdkegiatan` varchar(50)
,`kdsubkegiatan` varchar(50)
,`kdbelanja` varchar(50)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `jenisgu3`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `jenisgu3` (
`nourut` int(11)
,`tahun` char(4)
,`nomora2` char(5)
,`peruntukan` char(2)
,`keperluan` text
,`penerima` varchar(50)
,`jenisbelanja` char(1)
,`kodebagian` char(2)
,`kodegabungana2` varchar(50)
,`tglvalidasi` date
,`status` char(20)
,`jmlharga` bigint(20)
,`ppn` int(11)
,`pph` int(11)
,`daerah` int(11)
,`jenispph` varchar(255)
,`kdgabungan` varchar(50)
,`belanja` varchar(255)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `jumlahtotal`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `jumlahtotal` (
`nourut` int(11)
,`tahun` char(4)
,`nomora2` char(5)
,`peruntukan` char(2)
,`keperluan` text
,`penerima` varchar(50)
,`jenisbelanja` char(1)
,`kodebagian` char(2)
,`kodegabungana2` varchar(50)
,`tglvalidasi` date
,`status` char(20)
,`jmlharga` bigint(20)
,`ppn` int(11)
,`pph` int(11)
,`daerah` int(11)
,`jenispph` varchar(255)
,`kdgabungan` varchar(50)
,`kdkegiatan` varchar(50)
,`kdsubkegiatan` varchar(50)
,`kdbelanja` varchar(50)
,`tri1` bigint(20)
,`tri2` bigint(20)
,`tri3` bigint(20)
,`tri4` bigint(20)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `jumlahtotal2`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `jumlahtotal2` (
`nourut` int(11)
,`tahun` char(4)
,`nomora2` char(5)
,`peruntukan` char(2)
,`keperluan` text
,`penerima` varchar(50)
,`jenisbelanja` char(1)
,`kodebagian` char(2)
,`kodegabungana2` varchar(50)
,`tglvalidasi` date
,`status` char(20)
,`jmlharga` bigint(20)
,`ppn` int(11)
,`pph` int(11)
,`daerah` int(11)
,`jenispph` varchar(255)
,`kdgabungan` varchar(50)
,`kdkegiatan` varchar(50)
,`kdsubkegiatan` varchar(50)
,`kdbelanja` varchar(50)
,`tri1` bigint(20)
,`tri2` bigint(20)
,`tri3` bigint(20)
,`tri4` bigint(20)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `kartukendali`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `kartukendali` (
`kdkegiatan` varchar(255)
,`kdsubkegiatan` varchar(255)
,`kdgabungan` varchar(255)
,`belanja` varchar(255)
,`tahun` char(4)
,`tri1` bigint(20)
,`tri2` bigint(20)
,`tri3` bigint(20)
,`tri4` bigint(20)
,`jmlharga` bigint(20)
,`kodegabungana2` varchar(50)
,`tglvalidasi` date
,`status` char(20)
,`jenisbelanja` char(1)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `kartukendali2`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `kartukendali2` (
`kdkegiatan` varchar(255)
,`kdsubkegiatan` varchar(255)
,`kdgabungan` varchar(255)
,`belanja` varchar(255)
,`tahun` char(4)
,`tri1` bigint(20)
,`tri2` bigint(20)
,`tri3` bigint(20)
,`tri4` bigint(20)
,`jmlharga` bigint(20)
,`kodegabungana2` varchar(50)
,`tglvalidasi` date
,`status` char(20)
,`jenisbelanja` char(1)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `linkmaster`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `linkmaster` (
`nourut` int(10)
,`kode_user` char(10)
,`kodeakses` char(10)
,`tahun` char(4)
,`kdbidang` char(2)
,`kdkegiatan` varchar(255)
,`kdsubkegiatan` varchar(255)
,`kdbelanja` varchar(255)
,`belanja` varchar(255)
,`kdgabungan` varchar(255)
,`tri1` bigint(20)
,`tri2` bigint(20)
,`tri3` bigint(20)
,`tri4` bigint(20)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `linkmaster2`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `linkmaster2` (
`nourut` int(10)
,`kode_user` char(10)
,`kodeakses` char(10)
,`tahun` char(4)
,`kdbidang` char(2)
,`kdkegiatan` varchar(255)
,`kdsubkegiatan` varchar(255)
,`kdbelanja` varchar(255)
,`belanja` varchar(255)
,`kdgabungan` varchar(255)
,`tri1` bigint(20)
,`tri2` bigint(20)
,`tri3` bigint(20)
,`tri4` bigint(20)
,`kegiatan` varchar(255)
,`subkegiatan` varchar(255)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `orderdokumenpertahun`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `orderdokumenpertahun` (
`nourut` int(11)
,`kdkegiatan` varchar(255)
,`kegiatan` varchar(255)
,`kdsubkegiatan` varchar(255)
,`subkegiatan` varchar(255)
,`kdbelanja` varchar(255)
,`belanja` varchar(255)
,`kdgabungan` varchar(255)
,`tahun` char(4)
,`tri1` bigint(20)
,`tri2` bigint(20)
,`tri3` bigint(20)
,`tri4` bigint(20)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `orderdokumenpertahun_bagian`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `orderdokumenpertahun_bagian` (
`nourut` int(11)
,`kdkegiatan` varchar(255)
,`kegiatan` varchar(255)
,`kdsubkegiatan` varchar(255)
,`subkegiatan` varchar(255)
,`kdbelanja` varchar(255)
,`belanja` varchar(255)
,`kdgabungan` varchar(255)
,`tahun` char(4)
,`tri1` bigint(20)
,`tri2` bigint(20)
,`tri3` bigint(20)
,`tri4` bigint(20)
,`kodebagian` char(2)
,`kode_user` char(10)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `persyaratanspm`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `persyaratanspm` (
`nourut` int(11)
,`tahun` char(4)
,`nomora2` char(5)
,`peruntukan` char(2)
,`keperluan` text
,`penerima` varchar(50)
,`jenisbelanja` char(1)
,`kodebagian` char(2)
,`kodegabungana2` varchar(50)
,`tglvalidasi` date
,`status` char(20)
,`jmlharga` bigint(20)
,`ppn` int(11)
,`pph` int(11)
,`daerah` int(11)
,`jenispph` varchar(255)
,`kdgabungan` varchar(50)
,`kegiatan` varchar(255)
,`subkegiatan` varchar(255)
,`belanja` varchar(255)
,`kdkegiatan` varchar(50)
,`kdsubkegiatan` varchar(50)
,`kdbelanja` varchar(255)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `persyaratanspm2`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `persyaratanspm2` (
`nourut` int(11)
,`tahun` char(4)
,`nomora2` char(5)
,`peruntukan` char(2)
,`keperluan` text
,`penerima` varchar(50)
,`jenisbelanja` char(1)
,`kodebagian` char(2)
,`kodegabungana2` varchar(50)
,`tglvalidasi` date
,`status` char(20)
,`jmlharga` bigint(20)
,`ppn` int(11)
,`pph` int(11)
,`daerah` int(11)
,`jenispph` varchar(255)
,`kdgabungan` varchar(50)
,`kegiatan` varchar(255)
,`subkegiatan` varchar(255)
,`kdkegiatan` varchar(50)
,`kdsubkegiatan` varchar(50)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `persyaratanspm_asli`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `persyaratanspm_asli` (
`nourut` int(11)
,`tahun` char(4)
,`nomora2` char(5)
,`peruntukan` char(2)
,`keperluan` text
,`penerima` varchar(50)
,`jenisbelanja` char(1)
,`kodebagian` char(2)
,`kodegabungana2` varchar(50)
,`tglvalidasi` date
,`status` char(20)
,`jmlharga` bigint(20)
,`ppn` int(11)
,`pph` int(11)
,`daerah` int(11)
,`jenispph` varchar(255)
,`kdgabungan` varchar(50)
,`kegiatan` varchar(255)
,`subkegiatan` varchar(255)
,`belanja` varchar(255)
,`kdkegiatan` varchar(50)
,`kdsubkegiatan` varchar(50)
,`kdbelanja` varchar(255)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `persyaratanspm_copy`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `persyaratanspm_copy` (
`nourut` int(11)
,`tahun` char(4)
,`nomora2` char(5)
,`peruntukan` char(2)
,`keperluan` text
,`penerima` varchar(50)
,`jenisbelanja` char(1)
,`kodebagian` char(2)
,`kodegabungana2` varchar(50)
,`tglvalidasi` date
,`status` char(20)
,`jmlharga` bigint(20)
,`ppn` int(11)
,`pph` int(11)
,`daerah` int(11)
,`jenispph` varchar(255)
,`kdgabungan` varchar(50)
,`kegiatan` varchar(255)
,`subkegiatan` varchar(255)
,`belanja` varchar(255)
,`kdkegiatan` varchar(50)
,`kdsubkegiatan` varchar(50)
,`kdbelanja` varchar(255)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `rekapbelanja`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `rekapbelanja` (
`tahun` char(4)
,`kdkegiatan` varchar(255)
,`kdsubkegiatan` varchar(255)
,`kdbelanja` varchar(255)
,`belanja` varchar(255)
,`kdgabungan` varchar(255)
,`tri1` bigint(20)
,`tri2` bigint(20)
,`tri3` bigint(20)
,`tri4` bigint(20)
,`kode_user` int(12)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `rekapdokumenpertahun`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `rekapdokumenpertahun` (
`nourut` int(11)
,`kdkegiatan` varchar(255)
,`kegiatan` varchar(255)
,`kdsubkegiatan` varchar(255)
,`subkegiatan` varchar(255)
,`kdbelanja` varchar(255)
,`belanja` varchar(255)
,`kdgabungan` varchar(255)
,`tahun` char(4)
,`tri1` bigint(20)
,`tri2` bigint(20)
,`tri3` bigint(20)
,`tri4` bigint(20)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `rekapkegiatan`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `rekapkegiatan` (
`nourut` int(11)
,`kdkegiatan` varchar(255)
,`kegiatan` varchar(255)
,`kode_user` char(10)
,`tahun` char(4)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `rekapnominalperbidang`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `rekapnominalperbidang` (
`nourut` int(10)
,`jumlahharga` decimal(41,0)
,`jumlahppn` decimal(32,0)
,`jumlahpph` decimal(32,0)
,`jumlahdaerah` decimal(32,0)
,`kode_user` char(5)
,`tahun` char(4)
,`kdbidang` char(2)
,`kdkegiatan` varchar(50)
,`kdsubkegiatan` varchar(50)
,`kdbelanja` varchar(50)
,`tri1` bigint(20)
,`tri2` bigint(20)
,`tri3` bigint(20)
,`tri4` bigint(20)
,`bagian` varchar(255)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `rekaprinciana2`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `rekaprinciana2` (
`tahun` char(4)
,`jmlharga` bigint(20)
,`ppn` int(11)
,`pph` int(11)
,`jenispph` varchar(255)
,`kodegabungana2` varchar(50)
,`peruntukan` char(2)
,`keperluan` text
,`nomora2` char(5)
,`jenisbelanja` char(1)
,`kodebagian` char(2)
,`tglvalidasi` date
,`status` char(20)
,`kdgabungan` varchar(50)
,`kdsubkegiatan` varchar(50)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `rekapsubkegiatan`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `rekapsubkegiatan` (
`kode_user` int(12)
,`tahun` char(4)
,`kdkegiatan` varchar(255)
,`kdsubkegiatan` varchar(255)
,`subkegiatan` varchar(255)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `sumkegiatan`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `sumkegiatan` (
`nourut` int(11)
,`tahun` char(4)
,`nomora2` char(5)
,`peruntukan` char(2)
,`keperluan` text
,`penerima` varchar(50)
,`jenisbelanja` char(1)
,`kodebagian` char(2)
,`kodegabungana2` varchar(50)
,`tglvalidasi` date
,`status` char(20)
,`jmlharga` bigint(20)
,`ppn` int(11)
,`pph` int(11)
,`daerah` int(11)
,`jenispph` varchar(255)
,`kdgabungan` varchar(50)
,`kdkegiatan` varchar(50)
,`kdsubkegiatan` varchar(50)
,`kdbelanja` varchar(50)
,`tri1` bigint(20)
,`tri2` bigint(20)
,`tri3` bigint(20)
,`tri4` bigint(20)
);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_a2`
--

CREATE TABLE `tb_a2` (
  `nourut` int(11) NOT NULL,
  `kode_user` char(2) DEFAULT NULL,
  `tahun` char(4) DEFAULT NULL,
  `nomora2` char(5) DEFAULT NULL,
  `tgla2` date DEFAULT NULL,
  `peruntukan` char(2) DEFAULT NULL,
  `keperluan` text DEFAULT NULL,
  `penerima` varchar(50) DEFAULT NULL,
  `pemeriksa` char(2) DEFAULT NULL,
  `jenisbelanja` char(1) DEFAULT NULL,
  `ttd` char(2) DEFAULT NULL,
  `kodebagian` char(2) DEFAULT NULL,
  `kodegabungana2` varchar(50) DEFAULT NULL,
  `pptk` char(2) DEFAULT NULL,
  `tglvalidasi` date DEFAULT NULL,
  `status` char(20) DEFAULT NULL,
  `alamat` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_bagian`
--

CREATE TABLE `tb_bagian` (
  `kodebagian` char(4) NOT NULL,
  `bagian` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_bagian`
--

INSERT INTO `tb_bagian` (`kodebagian`, `bagian`) VALUES
('A', 'Sekretariat'),
('B', 'Bidang Pajak Daerah dan Retribusi'),
('C', 'Bidang PBB dan BPHTB'),
('D', '-'),
('E', 'Admin');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_belanja`
--

CREATE TABLE `tb_belanja` (
  `nourut` int(11) NOT NULL,
  `kdkegiatan` varchar(255) DEFAULT '',
  `kdsubkegiatan` varchar(255) DEFAULT '',
  `kdbelanja` varchar(255) DEFAULT '',
  `belanja` varchar(255) DEFAULT NULL,
  `kdgabungan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_belanja`
--

INSERT INTO `tb_belanja` (`nourut`, `kdkegiatan`, `kdsubkegiatan`, `kdbelanja`, `belanja`, `kdgabungan`) VALUES
(336, '5.02.01.2.01', '5.02.01.2.01.06', '5.1.02.01.01.0024', 'Belanja Alat/Bahan untuk Kegiatan Kantor-Alat Tulis Kantor', '5.02.01.2.01.06.5.1.02.01.01.0024'),
(337, '5.02.01.2.01', '5.02.01.2.01.06', '5.1.02.01.01.0026', 'Belanja Alat/Bahan untuk Kegiatan Kantor- Bahan Cetak', '5.02.01.2.01.06.5.1.02.01.01.0026'),
(338, '5.02.01.2.01', '5.02.01.2.01.06', '5.1.02.01.01.0052', 'Belanja Makanan dan Minuman Rapat', '5.02.01.2.01.06.5.1.02.01.01.0052'),
(339, '5.02.01.2.01', '5.02.01.2.01.06', '5.1.02.02.01.0047', 'Belanja Jasa Penyelenggaraan Acara', '5.02.01.2.01.06.5.1.02.02.01.0047'),
(340, '5.02.01.2.01', '5.02.01.2.01.06', '5.1.02.02.01.0071', 'Belanja Lembur', '5.02.01.2.01.06.5.1.02.02.01.0071'),
(341, '5.02.01.2.01', '5.02.01.2.01.06', '5.1.02.04.01.0001', 'Belanja Perjalanan Dinas Biasa', '5.02.01.2.01.06.5.1.02.04.01.0001'),
(342, '5.02.01.2.01', '5.02.01.2.01.06', '5.1.02.04.01.0003', 'Belanja Perjalanan Dinas Dalam Kota', '5.02.01.2.01.06.5.1.02.04.01.0003');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_bku`
--

CREATE TABLE `tb_bku` (
  `nourut` int(11) NOT NULL,
  `tahun` char(4) DEFAULT NULL,
  `nomora2` varchar(50) DEFAULT NULL,
  `keperluan` text DEFAULT NULL,
  `koderek` varchar(50) DEFAULT NULL,
  `terima` bigint(20) DEFAULT NULL,
  `keluar` bigint(20) DEFAULT NULL,
  `saldo` bigint(20) DEFAULT NULL,
  `kodegabungana2` varchar(50) DEFAULT NULL,
  `tglvalidasi` date DEFAULT NULL,
  `peruntukan` char(2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_bku2`
--

CREATE TABLE `tb_bku2` (
  `nourut` int(11) NOT NULL,
  `koderek` varchar(50) DEFAULT NULL,
  `terima` bigint(255) DEFAULT NULL,
  `keluar` bigint(255) DEFAULT NULL,
  `saldo` bigint(255) DEFAULT NULL,
  `kodegabungana2` varchar(50) DEFAULT NULL,
  `nomora2` varchar(50) DEFAULT NULL,
  `kodecari` char(10) DEFAULT NULL,
  `pph` varchar(255) DEFAULT NULL,
  `tglvalidasi` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_bku2_pajak`
--

CREATE TABLE `tb_bku2_pajak` (
  `nourut` int(11) NOT NULL,
  `tglvalidasi` date DEFAULT NULL,
  `nobukti` varchar(50) DEFAULT NULL,
  `uraian` text DEFAULT NULL,
  `nominal` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_bku_lama`
--

CREATE TABLE `tb_bku_lama` (
  `nourut` int(11) NOT NULL,
  `nomora2` varchar(50) DEFAULT NULL,
  `keperluan` text DEFAULT NULL,
  `kodegabungana2` varchar(50) DEFAULT NULL,
  `tglvalidasi` date DEFAULT NULL,
  `terima` int(11) DEFAULT NULL,
  `keluar` int(11) DEFAULT NULL,
  `saldo` int(11) DEFAULT NULL,
  `jenisbelanja` char(1) DEFAULT NULL,
  `nobku` char(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_dokumenpertahun`
--

CREATE TABLE `tb_dokumenpertahun` (
  `nourut` int(11) NOT NULL,
  `kdkegiatan` varchar(255) DEFAULT '',
  `kdsubkegiatan` varchar(255) DEFAULT '',
  `kdbelanja` varchar(255) DEFAULT '',
  `belanja` varchar(255) DEFAULT NULL,
  `kdgabungan` varchar(255) DEFAULT NULL,
  `tahun` char(4) DEFAULT NULL,
  `tri1` bigint(20) DEFAULT NULL,
  `tri2` bigint(20) DEFAULT NULL,
  `tri3` bigint(20) DEFAULT NULL,
  `tri4` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_dokumenpertahun`
--

INSERT INTO `tb_dokumenpertahun` (`nourut`, `kdkegiatan`, `kdsubkegiatan`, `kdbelanja`, `belanja`, `kdgabungan`, `tahun`, `tri1`, `tri2`, `tri3`, `tri4`) VALUES
(692, '5.02.01.2.01', '5.02.01.2.01.06', '5.1.02.01.01.0024', 'Belanja Alat/Bahan untuk Kegiatan Kantor-Alat Tulis Kantor', '5.02.01.2.01.06.5.1.02.01.01.0024', '2022', 1000000, 1000000, 1000000, 1000000),
(693, '5.02.01.2.01', '5.02.01.2.01.06', '5.1.02.01.01.0026', 'Belanja Alat/Bahan untuk Kegiatan Kantor- Bahan Cetak', '5.02.01.2.01.06.5.1.02.01.01.0026', '2022', 0, 0, 0, 0),
(694, '5.02.01.2.01', '5.02.01.2.01.06', '5.1.02.01.01.0052', 'Belanja Makanan dan Minuman Rapat', '5.02.01.2.01.06.5.1.02.01.01.0052', '2022', 0, 0, 0, 0),
(695, '5.02.01.2.01', '5.02.01.2.01.06', '5.1.02.02.01.0047', 'Belanja Jasa Penyelenggaraan Acara', '5.02.01.2.01.06.5.1.02.02.01.0047', '2022', 0, 0, 0, 0),
(696, '5.02.01.2.01', '5.02.01.2.01.06', '5.1.02.02.01.0071', 'Belanja Lembur', '5.02.01.2.01.06.5.1.02.02.01.0071', '2022', 0, 0, 0, 0),
(697, '5.02.01.2.01', '5.02.01.2.01.06', '5.1.02.04.01.0001', 'Belanja Perjalanan Dinas Biasa', '5.02.01.2.01.06.5.1.02.04.01.0001', '2022', 0, 0, 0, 0),
(698, '5.02.01.2.01', '5.02.01.2.01.06', '5.1.02.04.01.0003', 'Belanja Perjalanan Dinas Dalam Kota', '5.02.01.2.01.06.5.1.02.04.01.0003', '2022', 0, 0, 0, 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_dpa`
--

CREATE TABLE `tb_dpa` (
  `nourut` int(11) NOT NULL,
  `tahun` char(4) DEFAULT NULL,
  `nomordpa` varchar(50) DEFAULT NULL,
  `tgldpa` date DEFAULT NULL,
  `posisi` char(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_dpa`
--

INSERT INTO `tb_dpa` (`nourut`, `tahun`, `nomordpa`, `tgldpa`, `posisi`) VALUES
(4, '2022', 'DPA/A.1/5.02.0.00.0.00.03.0000/001/2022', '2022-01-03', 'Aktif');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_hak_akses`
--

CREATE TABLE `tb_hak_akses` (
  `nourut` int(10) NOT NULL,
  `kode_user` char(10) NOT NULL,
  `kodebagian` char(10) NOT NULL,
  `tahun` char(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_jenisbelanja`
--

CREATE TABLE `tb_jenisbelanja` (
  `nourut` int(2) NOT NULL,
  `jenisbelanja` varchar(255) DEFAULT NULL,
  `keterangan` char(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_jenisbelanja`
--

INSERT INTO `tb_jenisbelanja` (`nourut`, `jenisbelanja`, `keterangan`) VALUES
(1, 'BELANJA LANGSUNG (BARANG JASA )', 'BP/LS'),
(2, 'BELANJA TIDAK LANGSUNG', 'BP/LS'),
(3, 'BELANJA GANTI UANG PERSEDIAAN', 'BP/GU'),
(4, 'KELUAR', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_kegiatan`
--

CREATE TABLE `tb_kegiatan` (
  `nourut` int(11) NOT NULL,
  `kdkegiatan` varchar(255) DEFAULT '',
  `kegiatan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_kegiatan`
--

INSERT INTO `tb_kegiatan` (`nourut`, `kdkegiatan`, `kegiatan`) VALUES
(23, '5.02.01.2.01', 'Perencanaan, Penganggaran dan Evaluasi Kinerja Perangkat Daerah'),
(24, '5.02.01.2.05', 'Administrasi Kepegawaian Perangkat Daerah'),
(25, '5.02.01.2.06', 'Administrasi Umum Perangkat Daerah'),
(26, '5.02.01.2.07', 'Pengadaan Barang Milik Daerah Penunjang Urusan Pemerintah Daerah'),
(27, '5.02.01.2.08', 'Penyediaan Jasa Penunjang Urusan Pemerintahan Daerah'),
(28, '5.02.01.2.09', 'Pemeliharaan Barang Milik Daerah Penunjang Urusan Pemerintahan Daerah'),
(29, '5.02.04.2.01', 'Pengelolaan Pendapatan Daerah');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_lampirana2`
--

CREATE TABLE `tb_lampirana2` (
  `nourut` int(11) NOT NULL,
  `kodegabungana2` varchar(50) DEFAULT NULL,
  `nip` text DEFAULT NULL,
  `uang` int(11) DEFAULT NULL,
  `nomora2` char(10) DEFAULT NULL,
  `pph` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_pemeriksa`
--

CREATE TABLE `tb_pemeriksa` (
  `nourut` int(2) NOT NULL,
  `pemeriksa` char(20) DEFAULT NULL,
  `nippemeriksa` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_pemeriksa`
--

INSERT INTO `tb_pemeriksa` (`nourut`, `pemeriksa`, `nippemeriksa`) VALUES
(1, '-', '-');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_peruntukan`
--

CREATE TABLE `tb_peruntukan` (
  `nourut` int(2) NOT NULL,
  `peruntukan` char(20) DEFAULT NULL,
  `posisi` char(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_peruntukan`
--

INSERT INTO `tb_peruntukan` (`nourut`, `peruntukan`, `posisi`) VALUES
(1, 'GU-I', 'Aktif'),
(2, 'GU-II', 'Aktif'),
(3, 'GU-III', 'Aktif'),
(4, 'GU-IV', 'Aktif'),
(5, 'LS', 'Aktif'),
(6, 'UP', 'Aktif'),
(7, 'TU', 'Aktif'),
(8, 'GU V', 'Aktif'),
(9, 'GU VI', 'Aktif'),
(10, 'GU VII', 'Aktif'),
(11, 'GU VIII', 'Aktif'),
(13, 'GU IX', 'Aktif'),
(14, 'GU NIHIL', 'Aktif');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_pns`
--

CREATE TABLE `tb_pns` (
  `nourut` int(11) NOT NULL,
  `nama` varchar(255) DEFAULT NULL,
  `nip` varchar(255) DEFAULT NULL,
  `rekening` varchar(255) DEFAULT NULL,
  `gol` char(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_pns`
--

INSERT INTO `tb_pns` (`nourut`, `nama`, `nip`, `rekening`, `gol`) VALUES
(218, 'SUKANTO INDRA HIDAYAT', '19640618 199203 1 007', '3028089162', '3'),
(219, 'SAMSURI, SE', '19650401 199301 1 002', '3028158504', '3'),
(220, 'ALI ROSIDIN, S.IP', '19650503 200701 1 028', '3028209478', '3'),
(221, 'ROHADI, SE', '19660612 200801 1 009', '3028151984', '3'),
(222, 'Drs. MOCH. AGUS WAKHID, M.Kes.', '19661220 199203 1 004', '3028071450', '4'),
(223, 'Drs. AGUNG WIBOWO', '19670606 199803 1 007', '3028063465', '3'),
(224, 'WIKA AGUSTYONO, SH', '19670820 199403 1 011', '3028163354', '4'),
(225, 'SUHERLAN,SE', '19671221 200701 1 008', '3028210425', '3'),
(226, 'SUPARTI, SE', '19680605 200701 2 034', '3028039220', '3'),
(227, 'SUBANDI, SE, M.Si', '19690711 199103 1 010', '3028089839', '4'),
(229, 'AMINUDIN', '19690923 198903 1 002', '3028055331', '3'),
(230, 'SUYATNO EDDY, SE', '19720110 199903 1 002', '3028215460', '3'),
(231, 'JOELITA PRAMUDYANTI, SE', '19720721 201001 2 001', '3028222920', '3'),
(232, 'ARIS RIYANA, SE', '19731009 200801 2 007', '3028115481', '3'),
(233, 'UGI RAHARJO, SE', '19741101 200801 1 005', '3028050517', '3'),
(234, 'DIANA APRIANTI, SE', '19760425 201001 2 001', '3028125266', '3'),
(235, 'ANDI EKO SUPRIYADI, SE', '19760920 201001 1 003', '3028158598', '3'),
(236, 'YENI MAHLIATUN', '19790501 200801 2 019', '3028050479', '2'),
(237, 'M.L SETIYAWAN, SE.Ak', '19790530 200604 1 006', '3028049608', '3'),
(238, 'NURUL MASNUNIK, S.Si', '19810822 200801 2 001', '3028123557', '3'),
(239, 'SRI HOBI YUKASTINAH, SE', '19820114 200501 2 011', '3028049543', '3'),
(240, 'PRIYANTO TAMAMI, S.KOM', '19840409 201001 1 025', '3028051521', '3'),
(241, 'DWI TRIANA SAPUTRI, SE, M.M.', '19841113 200501 2 004', '3028206622', '3'),
(242, 'ISMA NURFEA HARDINI, SE, M.Si', '19850208 201101 2 007', '3028076125', '3'),
(243, 'YUSRINA ARDHI, S.IP', '19850620 200904 2 003', '3028221125', '3'),
(244, 'KHOERUL UMAM, S.Kom', '19860821 201101 1 005', '3028138911', '3'),
(245, 'AMRULLAH SURYO AJIE, M.Kom', '19870212 201101 1 005', '3028073622', '3'),
(246, 'FETIANA DWININGRUM, S.IP, M.Si', '19880223 200701 2 001', '3028185111', '3');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_pph`
--

CREATE TABLE `tb_pph` (
  `nourut` int(11) NOT NULL,
  `jenispph` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_pph`
--

INSERT INTO `tb_pph` (`nourut`, `jenispph`) VALUES
(1, 'PPh Ps. 21'),
(2, 'PPh Ps. 22'),
(3, 'PPh Ps. 23'),
(4, 'PPh Ps. 4 ayat 2');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_pptk`
--

CREATE TABLE `tb_pptk` (
  `nourut` int(11) NOT NULL,
  `namapptk` varchar(50) DEFAULT NULL,
  `nippptk` varchar(50) DEFAULT NULL,
  `posisi` char(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_pptk`
--

INSERT INTO `tb_pptk` (`nourut`, `namapptk`, `nippptk`, `posisi`) VALUES
(1, 'Drs. MOCH. AGUS WAKHID, M.Kes.', '19661220 199203 1 004', 'Aktif'),
(2, 'WIKA AGUSTYONO, SH', '19670820 199403 1 011', 'Aktif'),
(3, 'FETIANA DWININGRUM, S.IP, M.Si', '19880223 200701 2 001', 'Aktif');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_rinciana2`
--

CREATE TABLE `tb_rinciana2` (
  `nourut` int(11) NOT NULL,
  `kode_user` char(5) DEFAULT NULL,
  `tahun` char(4) DEFAULT NULL,
  `kdkegiatan` varchar(50) DEFAULT '',
  `kdsubkegiatan` varchar(50) DEFAULT NULL,
  `kdbelanja` varchar(50) DEFAULT NULL,
  `kdgabungan` varchar(50) DEFAULT NULL,
  `volume` int(11) DEFAULT NULL,
  `satuan` varchar(20) DEFAULT NULL,
  `harga` bigint(20) DEFAULT NULL,
  `jmlharga` bigint(20) DEFAULT NULL,
  `ppn` int(11) DEFAULT NULL,
  `pph` int(11) DEFAULT NULL,
  `daerah` int(11) DEFAULT NULL,
  `lainnya` int(11) DEFAULT NULL,
  `pembayaran` varchar(255) DEFAULT NULL,
  `kodegabungana2` varchar(50) DEFAULT '',
  `jenispph` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_saldo`
--

CREATE TABLE `tb_saldo` (
  `nourut` int(11) NOT NULL,
  `tgl` date DEFAULT NULL,
  `uraian` varchar(255) DEFAULT NULL,
  `saldo` bigint(255) DEFAULT NULL,
  `tgl2` date DEFAULT NULL,
  `pph` int(11) DEFAULT NULL,
  `tglsaldo` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_spm`
--

CREATE TABLE `tb_spm` (
  `nourut` int(11) NOT NULL,
  `tahun` char(4) DEFAULT NULL,
  `peruntukan` char(2) DEFAULT NULL,
  `kodegabungana2` varchar(50) DEFAULT NULL,
  `nospm` varchar(255) DEFAULT NULL,
  `tglspm` date DEFAULT NULL,
  `kodedpa` char(2) DEFAULT NULL,
  `sumberdana` varchar(50) DEFAULT NULL,
  `keperluan` text DEFAULT NULL,
  `penerima` varchar(50) DEFAULT NULL,
  `ttd` char(2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_sts`
--

CREATE TABLE `tb_sts` (
  `nourut` int(11) NOT NULL,
  `kodegabungana2` varchar(50) DEFAULT NULL,
  `uraian` text DEFAULT NULL,
  `uang` int(11) DEFAULT NULL,
  `nomora2` char(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_subkegiatan`
--

CREATE TABLE `tb_subkegiatan` (
  `nourut` int(11) NOT NULL,
  `kdkegiatan` varchar(255) DEFAULT '',
  `kdsubkegiatan` varchar(255) DEFAULT '',
  `subkegiatan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_subkegiatan`
--

INSERT INTO `tb_subkegiatan` (`nourut`, `kdkegiatan`, `kdsubkegiatan`, `subkegiatan`) VALUES
(52, '5.02.01.2.01', '5.02.01.2.01.06', 'Koordinasi dan Penyusunan Laporan Capaian Kinerja dan Ikhtisar Realisasi Kinerja SKPD');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_tahun`
--

CREATE TABLE `tb_tahun` (
  `nourut` int(11) NOT NULL,
  `tahun` char(4) DEFAULT NULL,
  `namapa` varchar(50) DEFAULT '',
  `nippa` varchar(50) DEFAULT '',
  `namappk` varchar(50) DEFAULT NULL,
  `nipppk` varchar(50) DEFAULT NULL,
  `namabendahara` varchar(50) DEFAULT '',
  `nipbendahara` varchar(50) NOT NULL,
  `posisi` char(5) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Dumping data untuk tabel `tb_tahun`
--

INSERT INTO `tb_tahun` (`nourut`, `tahun`, `namapa`, `nippa`, `namappk`, `nipppk`, `namabendahara`, `nipbendahara`, `posisi`) VALUES
(16, '2022', 'SUBANDI, SE, M.Si', '19690711 199103 1 010', 'DWI TRIANA SAPUTRI, SE, M.M.', '19841113 200501 2 004', 'ARIS RIYANA, SE', '19731009 200801 2 007', 'Aktif');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_terbilang`
--

CREATE TABLE `tb_terbilang` (
  `nourut` int(11) NOT NULL,
  `kodegabungana2` varchar(50) DEFAULT NULL,
  `terbilang` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `userbkd`
--

CREATE TABLE `userbkd` (
  `kode_user` int(12) NOT NULL,
  `username` varchar(45) DEFAULT NULL,
  `passwd` varchar(285) DEFAULT NULL,
  `level` char(20) NOT NULL,
  `kodebagian` char(2) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `userbkd`
--

INSERT INTO `userbkd` (`kode_user`, `username`, `passwd`, `level`, `kodebagian`) VALUES
(3, 'admin', '$2y$10$RINqttBuuiuHHOYdByNQRuRYi/VoMSxTg7UBXehbYCoEp314mkU3m', 'admin', 'E'),
(12, 'retribusi', '$2y$10$ifTyjtb8J2EfTCExCRtByOad1nNH5svboNF7ezb8yCK4EL.cXvchy', 'user', 'B'),
(13, 'sekretariat', '$2y$10$n7uGkf6RHOmvPqHsj4U/be/KbouIXFgtC8xmB6W6VME8VXNvIXAJ2', 'user', 'A'),
(14, 'pbbbphtb', '$2y$10$64N3lyQWhEy5ECfvHvL6Y.halnyfSAeEnyiLz/oc0DMpR1ODzpjYO', 'user', 'C');

-- --------------------------------------------------------

--
-- Struktur dari tabel `userbkd2`
--

CREATE TABLE `userbkd2` (
  `kode_user` int(4) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(250) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `level` varchar(20) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Dumping data untuk tabel `userbkd2`
--

INSERT INTO `userbkd2` (`kode_user`, `username`, `password`, `nama`, `level`) VALUES
(4, 'dimas', '$2y$10$MsYuvj9v.GYjcdp2KA0at.tx05GNOgYKrO3.Vp4bUSzApC4TEzkdq', 'Admin Pengurusan SPPD', 'Admin');

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `viebukukas`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `viebukukas` (
`tglvalidasi` date
,`nomora2` varchar(50)
,`keperluan` text
,`terima` bigint(255)
,`keluar` bigint(255)
,`saldo` bigint(255)
,`terimaasli` bigint(20)
,`keluarasli` bigint(20)
,`saldoasli` bigint(20)
,`koderek` varchar(50)
,`nourut` int(11)
);

-- --------------------------------------------------------

--
-- Struktur untuk view `carihakakses`
--
DROP TABLE IF EXISTS `carihakakses`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `carihakakses`  AS  select `tb_dokumenpertahun`.`nourut` AS `nourut`,`tb_dokumenpertahun`.`kdkegiatan` AS `kdkegiatan`,`tb_kegiatan`.`kegiatan` AS `kegiatan`,`tb_dokumenpertahun`.`kdsubkegiatan` AS `kdsubkegiatan`,`tb_subkegiatan`.`subkegiatan` AS `subkegiatan`,`tb_dokumenpertahun`.`kdbelanja` AS `kdbelanja`,`tb_dokumenpertahun`.`belanja` AS `belanja`,`tb_dokumenpertahun`.`kdgabungan` AS `kdgabungan`,`tb_dokumenpertahun`.`tahun` AS `tahun` from ((`tb_dokumenpertahun` join `tb_kegiatan` on(`tb_dokumenpertahun`.`kdkegiatan` = `tb_kegiatan`.`kdkegiatan`)) join `tb_subkegiatan` on(`tb_dokumenpertahun`.`kdsubkegiatan` = `tb_subkegiatan`.`kdsubkegiatan`)) ;

-- --------------------------------------------------------

--
-- Struktur untuk view `cariuangsts2`
--
DROP TABLE IF EXISTS `cariuangsts2`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `cariuangsts2`  AS  select `tb_rinciana2`.`tahun` AS `tahun`,`tb_rinciana2`.`jmlharga` AS `jmlharga`,`tb_rinciana2`.`ppn` AS `ppn`,`tb_rinciana2`.`pph` AS `pph`,`tb_rinciana2`.`jenispph` AS `jenispph`,`tb_a2`.`kodegabungana2` AS `kodegabungana2`,`tb_a2`.`peruntukan` AS `peruntukan`,`tb_a2`.`keperluan` AS `keperluan`,`tb_a2`.`nomora2` AS `nomora2`,`tb_a2`.`jenisbelanja` AS `jenisbelanja`,`tb_a2`.`kodebagian` AS `kodebagian`,`tb_a2`.`tglvalidasi` AS `tglvalidasi`,`tb_a2`.`status` AS `status`,`tb_rinciana2`.`kdgabungan` AS `kdgabungan`,`tb_rinciana2`.`kdsubkegiatan` AS `kdsubkegiatan`,`tb_sts`.`uang` AS `uang` from ((`tb_rinciana2` left join `tb_a2` on(`tb_rinciana2`.`kodegabungana2` = `tb_a2`.`kodegabungana2`)) join `tb_sts` on(`tb_a2`.`kodegabungana2` = `tb_sts`.`kodegabungana2`)) ;

-- --------------------------------------------------------

--
-- Struktur untuk view `gab_rinciana2_dan_a2`
--
DROP TABLE IF EXISTS `gab_rinciana2_dan_a2`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `gab_rinciana2_dan_a2`  AS  select `tb_rinciana2`.`nourut` AS `nourut`,`tb_rinciana2`.`kode_user` AS `kode_user`,`tb_rinciana2`.`tahun` AS `tahun`,`tb_rinciana2`.`kdkegiatan` AS `kdkegiatan`,`tb_rinciana2`.`kdsubkegiatan` AS `kdsubkegiatan`,`tb_rinciana2`.`kdbelanja` AS `kdbelanja`,`tb_rinciana2`.`kdgabungan` AS `kdgabungan`,`tb_rinciana2`.`volume` AS `volume`,`tb_rinciana2`.`satuan` AS `satuan`,`tb_rinciana2`.`harga` AS `harga`,`tb_rinciana2`.`jmlharga` AS `jmlharga`,`tb_rinciana2`.`ppn` AS `ppn`,`tb_rinciana2`.`pph` AS `pph`,`tb_rinciana2`.`daerah` AS `daerah`,`tb_rinciana2`.`lainnya` AS `lainnya`,`tb_rinciana2`.`pembayaran` AS `pembayaran`,`tb_rinciana2`.`kodegabungana2` AS `kodegabungana2`,`tb_rinciana2`.`jenispph` AS `jenispph`,`tb_a2`.`tglvalidasi` AS `tglvalidasi`,`tb_a2`.`status` AS `status`,`tb_a2`.`kodebagian` AS `kodebagian` from (`tb_rinciana2` join `tb_a2` on(`tb_rinciana2`.`kodegabungana2` = `tb_a2`.`kodegabungana2`)) ;

-- --------------------------------------------------------

--
-- Struktur untuk view `hasilhakakses`
--
DROP TABLE IF EXISTS `hasilhakakses`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `hasilhakakses`  AS  select `userbkd`.`username` AS `username`,`tb_dokumenpertahun`.`kdsubkegiatan` AS `kdsubkegiatan`,`tb_dokumenpertahun`.`kdbelanja` AS `kdbelanja`,`tb_dokumenpertahun`.`belanja` AS `belanja`,`tb_dokumenpertahun`.`tahun` AS `tahun`,`tb_hak_akses`.`kode_user` AS `kode_user`,`tb_hak_akses`.`nourut` AS `nourut`,`tb_dokumenpertahun`.`kdkegiatan` AS `kdkegiatan` from ((`tb_hak_akses` join `tb_dokumenpertahun` on(`tb_hak_akses`.`kodebagian` = `tb_dokumenpertahun`.`nourut`)) join `userbkd` on(`tb_hak_akses`.`kode_user` = `userbkd`.`kode_user`)) ;

-- --------------------------------------------------------

--
-- Struktur untuk view `jenisgu`
--
DROP TABLE IF EXISTS `jenisgu`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `jenisgu`  AS  select `tb_a2`.`nourut` AS `nourut`,`tb_a2`.`tahun` AS `tahun`,`tb_a2`.`nomora2` AS `nomora2`,`tb_a2`.`peruntukan` AS `peruntukan`,`tb_a2`.`keperluan` AS `keperluan`,`tb_a2`.`penerima` AS `penerima`,`tb_a2`.`jenisbelanja` AS `jenisbelanja`,`tb_a2`.`kodebagian` AS `kodebagian`,`tb_a2`.`kodegabungana2` AS `kodegabungana2`,`tb_a2`.`tglvalidasi` AS `tglvalidasi`,`tb_a2`.`status` AS `status`,`tb_rinciana2`.`jmlharga` AS `jmlharga`,`tb_rinciana2`.`ppn` AS `ppn`,`tb_rinciana2`.`pph` AS `pph`,`tb_rinciana2`.`daerah` AS `daerah`,`tb_rinciana2`.`jenispph` AS `jenispph`,`tb_rinciana2`.`kdgabungan` AS `kdgabungan`,`tb_belanja`.`belanja` AS `belanja` from ((`tb_a2` left join `tb_rinciana2` on(`tb_a2`.`kodegabungana2` = `tb_rinciana2`.`kodegabungana2`)) left join `tb_belanja` on(`tb_rinciana2`.`kdgabungan` = `tb_belanja`.`kdgabungan`)) order by `tb_rinciana2`.`kdgabungan`,`tb_a2`.`tglvalidasi` ;

-- --------------------------------------------------------

--
-- Struktur untuk view `jenisgu2`
--
DROP TABLE IF EXISTS `jenisgu2`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `jenisgu2`  AS  select `tb_a2`.`nourut` AS `nourut`,`tb_a2`.`tahun` AS `tahun`,`tb_a2`.`nomora2` AS `nomora2`,`tb_a2`.`peruntukan` AS `peruntukan`,`tb_a2`.`keperluan` AS `keperluan`,`tb_a2`.`penerima` AS `penerima`,`tb_a2`.`jenisbelanja` AS `jenisbelanja`,`tb_a2`.`kodebagian` AS `kodebagian`,`tb_a2`.`kodegabungana2` AS `kodegabungana2`,`tb_a2`.`tglvalidasi` AS `tglvalidasi`,`tb_a2`.`status` AS `status`,`tb_rinciana2`.`jmlharga` AS `jmlharga`,`tb_rinciana2`.`ppn` AS `ppn`,`tb_rinciana2`.`pph` AS `pph`,`tb_rinciana2`.`daerah` AS `daerah`,`tb_rinciana2`.`jenispph` AS `jenispph`,`tb_rinciana2`.`kdgabungan` AS `kdgabungan`,`tb_rinciana2`.`kdkegiatan` AS `kdkegiatan`,`tb_rinciana2`.`kdsubkegiatan` AS `kdsubkegiatan`,`tb_rinciana2`.`kdbelanja` AS `kdbelanja` from (`tb_a2` left join `tb_rinciana2` on(`tb_a2`.`kodegabungana2` = `tb_rinciana2`.`kodegabungana2`)) ;

-- --------------------------------------------------------

--
-- Struktur untuk view `jenisgu3`
--
DROP TABLE IF EXISTS `jenisgu3`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `jenisgu3`  AS  select `tb_a2`.`nourut` AS `nourut`,`tb_a2`.`tahun` AS `tahun`,`tb_a2`.`nomora2` AS `nomora2`,`tb_a2`.`peruntukan` AS `peruntukan`,`tb_a2`.`keperluan` AS `keperluan`,`tb_a2`.`penerima` AS `penerima`,`tb_a2`.`jenisbelanja` AS `jenisbelanja`,`tb_a2`.`kodebagian` AS `kodebagian`,`tb_a2`.`kodegabungana2` AS `kodegabungana2`,`tb_a2`.`tglvalidasi` AS `tglvalidasi`,`tb_a2`.`status` AS `status`,`tb_rinciana2`.`jmlharga` AS `jmlharga`,`tb_rinciana2`.`ppn` AS `ppn`,`tb_rinciana2`.`pph` AS `pph`,`tb_rinciana2`.`daerah` AS `daerah`,`tb_rinciana2`.`jenispph` AS `jenispph`,`tb_rinciana2`.`kdgabungan` AS `kdgabungan`,`tb_belanja`.`belanja` AS `belanja` from ((`tb_a2` join `tb_rinciana2` on(`tb_a2`.`kodegabungana2` = `tb_rinciana2`.`kodegabungana2`)) join `tb_belanja` on(`tb_rinciana2`.`kdgabungan` = `tb_belanja`.`kdgabungan`)) order by `tb_rinciana2`.`kdgabungan`,`tb_a2`.`tglvalidasi` ;

-- --------------------------------------------------------

--
-- Struktur untuk view `jumlahtotal`
--
DROP TABLE IF EXISTS `jumlahtotal`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `jumlahtotal`  AS  select `jenisgu2`.`nourut` AS `nourut`,`jenisgu2`.`tahun` AS `tahun`,`jenisgu2`.`nomora2` AS `nomora2`,`jenisgu2`.`peruntukan` AS `peruntukan`,`jenisgu2`.`keperluan` AS `keperluan`,`jenisgu2`.`penerima` AS `penerima`,`jenisgu2`.`jenisbelanja` AS `jenisbelanja`,`jenisgu2`.`kodebagian` AS `kodebagian`,`jenisgu2`.`kodegabungana2` AS `kodegabungana2`,`jenisgu2`.`tglvalidasi` AS `tglvalidasi`,`jenisgu2`.`status` AS `status`,`jenisgu2`.`jmlharga` AS `jmlharga`,`jenisgu2`.`ppn` AS `ppn`,`jenisgu2`.`pph` AS `pph`,`jenisgu2`.`daerah` AS `daerah`,`jenisgu2`.`jenispph` AS `jenispph`,`jenisgu2`.`kdgabungan` AS `kdgabungan`,`jenisgu2`.`kdkegiatan` AS `kdkegiatan`,`jenisgu2`.`kdsubkegiatan` AS `kdsubkegiatan`,`jenisgu2`.`kdbelanja` AS `kdbelanja`,`tb_dokumenpertahun`.`tri1` AS `tri1`,`tb_dokumenpertahun`.`tri2` AS `tri2`,`tb_dokumenpertahun`.`tri3` AS `tri3`,`tb_dokumenpertahun`.`tri4` AS `tri4` from (`jenisgu2` left join `tb_dokumenpertahun` on(`jenisgu2`.`kdgabungan` = `tb_dokumenpertahun`.`kdgabungan` and `jenisgu2`.`tahun` = `tb_dokumenpertahun`.`tahun`)) group by `jenisgu2`.`kdgabungan` ;

-- --------------------------------------------------------

--
-- Struktur untuk view `jumlahtotal2`
--
DROP TABLE IF EXISTS `jumlahtotal2`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `jumlahtotal2`  AS  select `jenisgu2`.`nourut` AS `nourut`,`jenisgu2`.`tahun` AS `tahun`,`jenisgu2`.`nomora2` AS `nomora2`,`jenisgu2`.`peruntukan` AS `peruntukan`,`jenisgu2`.`keperluan` AS `keperluan`,`jenisgu2`.`penerima` AS `penerima`,`jenisgu2`.`jenisbelanja` AS `jenisbelanja`,`jenisgu2`.`kodebagian` AS `kodebagian`,`jenisgu2`.`kodegabungana2` AS `kodegabungana2`,`jenisgu2`.`tglvalidasi` AS `tglvalidasi`,`jenisgu2`.`status` AS `status`,`jenisgu2`.`jmlharga` AS `jmlharga`,`jenisgu2`.`ppn` AS `ppn`,`jenisgu2`.`pph` AS `pph`,`jenisgu2`.`daerah` AS `daerah`,`jenisgu2`.`jenispph` AS `jenispph`,`jenisgu2`.`kdgabungan` AS `kdgabungan`,`jenisgu2`.`kdkegiatan` AS `kdkegiatan`,`jenisgu2`.`kdsubkegiatan` AS `kdsubkegiatan`,`jenisgu2`.`kdbelanja` AS `kdbelanja`,`tb_dokumenpertahun`.`tri1` AS `tri1`,`tb_dokumenpertahun`.`tri2` AS `tri2`,`tb_dokumenpertahun`.`tri3` AS `tri3`,`tb_dokumenpertahun`.`tri4` AS `tri4` from (`jenisgu2` left join `tb_dokumenpertahun` on(`jenisgu2`.`kdgabungan` = `tb_dokumenpertahun`.`kdgabungan` and `jenisgu2`.`tahun` = `tb_dokumenpertahun`.`tahun`)) ;

-- --------------------------------------------------------

--
-- Struktur untuk view `kartukendali`
--
DROP TABLE IF EXISTS `kartukendali`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `kartukendali`  AS  select `tb_dokumenpertahun`.`kdkegiatan` AS `kdkegiatan`,`tb_dokumenpertahun`.`kdsubkegiatan` AS `kdsubkegiatan`,`tb_dokumenpertahun`.`kdgabungan` AS `kdgabungan`,`tb_dokumenpertahun`.`belanja` AS `belanja`,`tb_dokumenpertahun`.`tahun` AS `tahun`,`tb_dokumenpertahun`.`tri1` AS `tri1`,`tb_dokumenpertahun`.`tri2` AS `tri2`,`tb_dokumenpertahun`.`tri3` AS `tri3`,`tb_dokumenpertahun`.`tri4` AS `tri4`,`tb_rinciana2`.`jmlharga` AS `jmlharga`,`tb_rinciana2`.`kodegabungana2` AS `kodegabungana2`,`tb_a2`.`tglvalidasi` AS `tglvalidasi`,`tb_a2`.`status` AS `status`,`tb_a2`.`jenisbelanja` AS `jenisbelanja` from ((`tb_dokumenpertahun` left join `tb_rinciana2` on(`tb_dokumenpertahun`.`kdgabungan` = `tb_rinciana2`.`kdgabungan` and `tb_dokumenpertahun`.`tahun` = `tb_rinciana2`.`tahun`)) left join `tb_a2` on(`tb_rinciana2`.`kodegabungana2` = `tb_a2`.`kodegabungana2`)) ;

-- --------------------------------------------------------

--
-- Struktur untuk view `kartukendali2`
--
DROP TABLE IF EXISTS `kartukendali2`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `kartukendali2`  AS  select `tb_dokumenpertahun`.`kdkegiatan` AS `kdkegiatan`,`tb_dokumenpertahun`.`kdsubkegiatan` AS `kdsubkegiatan`,`tb_dokumenpertahun`.`kdgabungan` AS `kdgabungan`,`tb_dokumenpertahun`.`belanja` AS `belanja`,`tb_dokumenpertahun`.`tahun` AS `tahun`,`tb_dokumenpertahun`.`tri1` AS `tri1`,`tb_dokumenpertahun`.`tri2` AS `tri2`,`tb_dokumenpertahun`.`tri3` AS `tri3`,`tb_dokumenpertahun`.`tri4` AS `tri4`,`tb_rinciana2`.`jmlharga` AS `jmlharga`,`tb_rinciana2`.`kodegabungana2` AS `kodegabungana2`,`tb_a2`.`tglvalidasi` AS `tglvalidasi`,`tb_a2`.`status` AS `status`,`tb_a2`.`jenisbelanja` AS `jenisbelanja` from ((`tb_dokumenpertahun` left join `tb_rinciana2` on(`tb_dokumenpertahun`.`kdgabungan` = `tb_rinciana2`.`kdgabungan` and `tb_dokumenpertahun`.`tahun` = `tb_rinciana2`.`tahun`)) left join `tb_a2` on(`tb_rinciana2`.`kodegabungana2` = `tb_a2`.`kodegabungana2`)) group by `tb_dokumenpertahun`.`kdgabungan` ;

-- --------------------------------------------------------

--
-- Struktur untuk view `linkmaster`
--
DROP TABLE IF EXISTS `linkmaster`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `linkmaster`  AS  select `tb_hak_akses`.`nourut` AS `nourut`,`tb_hak_akses`.`kode_user` AS `kode_user`,`tb_hak_akses`.`kodebagian` AS `kodeakses`,`tb_hak_akses`.`tahun` AS `tahun`,`userbkd`.`kodebagian` AS `kdbidang`,`tb_dokumenpertahun`.`kdkegiatan` AS `kdkegiatan`,`tb_dokumenpertahun`.`kdsubkegiatan` AS `kdsubkegiatan`,`tb_dokumenpertahun`.`kdbelanja` AS `kdbelanja`,`tb_dokumenpertahun`.`belanja` AS `belanja`,`tb_dokumenpertahun`.`kdgabungan` AS `kdgabungan`,`tb_dokumenpertahun`.`tri1` AS `tri1`,`tb_dokumenpertahun`.`tri2` AS `tri2`,`tb_dokumenpertahun`.`tri3` AS `tri3`,`tb_dokumenpertahun`.`tri4` AS `tri4` from ((`tb_hak_akses` join `userbkd` on(`tb_hak_akses`.`kode_user` = `userbkd`.`kode_user`)) join `tb_dokumenpertahun` on(`tb_hak_akses`.`kodebagian` = `tb_dokumenpertahun`.`nourut`)) ;

-- --------------------------------------------------------

--
-- Struktur untuk view `linkmaster2`
--
DROP TABLE IF EXISTS `linkmaster2`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `linkmaster2`  AS  select `linkmaster`.`nourut` AS `nourut`,`linkmaster`.`kode_user` AS `kode_user`,`linkmaster`.`kodeakses` AS `kodeakses`,`linkmaster`.`tahun` AS `tahun`,`linkmaster`.`kdbidang` AS `kdbidang`,`linkmaster`.`kdkegiatan` AS `kdkegiatan`,`linkmaster`.`kdsubkegiatan` AS `kdsubkegiatan`,`linkmaster`.`kdbelanja` AS `kdbelanja`,`linkmaster`.`belanja` AS `belanja`,`linkmaster`.`kdgabungan` AS `kdgabungan`,`linkmaster`.`tri1` AS `tri1`,`linkmaster`.`tri2` AS `tri2`,`linkmaster`.`tri3` AS `tri3`,`linkmaster`.`tri4` AS `tri4`,`tb_kegiatan`.`kegiatan` AS `kegiatan`,`tb_subkegiatan`.`subkegiatan` AS `subkegiatan` from ((`linkmaster` join `tb_kegiatan` on(`linkmaster`.`kdkegiatan` = `tb_kegiatan`.`kdkegiatan`)) join `tb_subkegiatan` on(`linkmaster`.`kdsubkegiatan` = `tb_subkegiatan`.`kdsubkegiatan`)) ;

-- --------------------------------------------------------

--
-- Struktur untuk view `orderdokumenpertahun`
--
DROP TABLE IF EXISTS `orderdokumenpertahun`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `orderdokumenpertahun`  AS  select `tb_dokumenpertahun`.`nourut` AS `nourut`,`tb_kegiatan`.`kdkegiatan` AS `kdkegiatan`,`tb_kegiatan`.`kegiatan` AS `kegiatan`,`tb_subkegiatan`.`kdsubkegiatan` AS `kdsubkegiatan`,`tb_subkegiatan`.`subkegiatan` AS `subkegiatan`,`tb_dokumenpertahun`.`kdbelanja` AS `kdbelanja`,`tb_dokumenpertahun`.`belanja` AS `belanja`,`tb_dokumenpertahun`.`kdgabungan` AS `kdgabungan`,`tb_dokumenpertahun`.`tahun` AS `tahun`,`tb_dokumenpertahun`.`tri1` AS `tri1`,`tb_dokumenpertahun`.`tri2` AS `tri2`,`tb_dokumenpertahun`.`tri3` AS `tri3`,`tb_dokumenpertahun`.`tri4` AS `tri4` from ((`tb_dokumenpertahun` join `tb_kegiatan` on(`tb_dokumenpertahun`.`kdkegiatan` = `tb_kegiatan`.`kdkegiatan`)) join `tb_subkegiatan` on(`tb_dokumenpertahun`.`kdsubkegiatan` = `tb_subkegiatan`.`kdsubkegiatan`)) order by `tb_dokumenpertahun`.`kdkegiatan`,`tb_dokumenpertahun`.`kdsubkegiatan`,`tb_dokumenpertahun`.`kdbelanja` ;

-- --------------------------------------------------------

--
-- Struktur untuk view `orderdokumenpertahun_bagian`
--
DROP TABLE IF EXISTS `orderdokumenpertahun_bagian`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `orderdokumenpertahun_bagian`  AS  select `tb_dokumenpertahun`.`nourut` AS `nourut`,`tb_kegiatan`.`kdkegiatan` AS `kdkegiatan`,`tb_kegiatan`.`kegiatan` AS `kegiatan`,`tb_subkegiatan`.`kdsubkegiatan` AS `kdsubkegiatan`,`tb_subkegiatan`.`subkegiatan` AS `subkegiatan`,`tb_dokumenpertahun`.`kdbelanja` AS `kdbelanja`,`tb_dokumenpertahun`.`belanja` AS `belanja`,`tb_dokumenpertahun`.`kdgabungan` AS `kdgabungan`,`tb_dokumenpertahun`.`tahun` AS `tahun`,`tb_dokumenpertahun`.`tri1` AS `tri1`,`tb_dokumenpertahun`.`tri2` AS `tri2`,`tb_dokumenpertahun`.`tri3` AS `tri3`,`tb_dokumenpertahun`.`tri4` AS `tri4`,`userbkd`.`kodebagian` AS `kodebagian`,`tb_hak_akses`.`kode_user` AS `kode_user` from ((((`tb_dokumenpertahun` join `tb_kegiatan` on(`tb_dokumenpertahun`.`kdkegiatan` = `tb_kegiatan`.`kdkegiatan`)) join `tb_subkegiatan` on(`tb_dokumenpertahun`.`kdsubkegiatan` = `tb_subkegiatan`.`kdsubkegiatan`)) join `tb_hak_akses` on(`tb_dokumenpertahun`.`nourut` = `tb_hak_akses`.`kodebagian`)) join `userbkd` on(`tb_hak_akses`.`kode_user` = `userbkd`.`kode_user`)) order by `tb_dokumenpertahun`.`kdkegiatan`,`tb_dokumenpertahun`.`kdsubkegiatan`,`tb_dokumenpertahun`.`kdbelanja` ;

-- --------------------------------------------------------

--
-- Struktur untuk view `persyaratanspm`
--
DROP TABLE IF EXISTS `persyaratanspm`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `persyaratanspm`  AS  select `tb_a2`.`nourut` AS `nourut`,`tb_a2`.`tahun` AS `tahun`,`tb_a2`.`nomora2` AS `nomora2`,`tb_a2`.`peruntukan` AS `peruntukan`,`tb_a2`.`keperluan` AS `keperluan`,`tb_a2`.`penerima` AS `penerima`,`tb_a2`.`jenisbelanja` AS `jenisbelanja`,`tb_a2`.`kodebagian` AS `kodebagian`,`tb_a2`.`kodegabungana2` AS `kodegabungana2`,`tb_a2`.`tglvalidasi` AS `tglvalidasi`,`tb_a2`.`status` AS `status`,`tb_rinciana2`.`jmlharga` AS `jmlharga`,`tb_rinciana2`.`ppn` AS `ppn`,`tb_rinciana2`.`pph` AS `pph`,`tb_rinciana2`.`daerah` AS `daerah`,`tb_rinciana2`.`jenispph` AS `jenispph`,`tb_rinciana2`.`kdgabungan` AS `kdgabungan`,`tb_kegiatan`.`kegiatan` AS `kegiatan`,`tb_subkegiatan`.`subkegiatan` AS `subkegiatan`,`tb_belanja`.`belanja` AS `belanja`,`tb_rinciana2`.`kdkegiatan` AS `kdkegiatan`,`tb_rinciana2`.`kdsubkegiatan` AS `kdsubkegiatan`,`tb_belanja`.`kdbelanja` AS `kdbelanja` from ((((`tb_a2` join `tb_rinciana2` on(`tb_a2`.`kodegabungana2` = `tb_rinciana2`.`kodegabungana2`)) join `tb_belanja` on(`tb_rinciana2`.`kdgabungan` = `tb_belanja`.`kdgabungan` and `tb_rinciana2`.`kdgabungan` = `tb_belanja`.`kdgabungan`)) join `tb_kegiatan` on(`tb_rinciana2`.`kdkegiatan` = `tb_kegiatan`.`kdkegiatan`)) join `tb_subkegiatan` on(`tb_rinciana2`.`kdsubkegiatan` = `tb_subkegiatan`.`kdsubkegiatan`)) where `tb_a2`.`status` = 'Final' order by `tb_rinciana2`.`kdgabungan`,`tb_a2`.`tglvalidasi` ;

-- --------------------------------------------------------

--
-- Struktur untuk view `persyaratanspm2`
--
DROP TABLE IF EXISTS `persyaratanspm2`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `persyaratanspm2`  AS  select `tb_a2`.`nourut` AS `nourut`,`tb_a2`.`tahun` AS `tahun`,`tb_a2`.`nomora2` AS `nomora2`,`tb_a2`.`peruntukan` AS `peruntukan`,`tb_a2`.`keperluan` AS `keperluan`,`tb_a2`.`penerima` AS `penerima`,`tb_a2`.`jenisbelanja` AS `jenisbelanja`,`tb_a2`.`kodebagian` AS `kodebagian`,`tb_a2`.`kodegabungana2` AS `kodegabungana2`,`tb_a2`.`tglvalidasi` AS `tglvalidasi`,`tb_a2`.`status` AS `status`,`tb_rinciana2`.`jmlharga` AS `jmlharga`,`tb_rinciana2`.`ppn` AS `ppn`,`tb_rinciana2`.`pph` AS `pph`,`tb_rinciana2`.`daerah` AS `daerah`,`tb_rinciana2`.`jenispph` AS `jenispph`,`tb_rinciana2`.`kdgabungan` AS `kdgabungan`,`tb_kegiatan`.`kegiatan` AS `kegiatan`,`tb_subkegiatan`.`subkegiatan` AS `subkegiatan`,`tb_rinciana2`.`kdkegiatan` AS `kdkegiatan`,`tb_rinciana2`.`kdsubkegiatan` AS `kdsubkegiatan` from (((`tb_a2` left join `tb_rinciana2` on(`tb_a2`.`kodegabungana2` = `tb_rinciana2`.`kodegabungana2`)) left join `tb_kegiatan` on(`tb_rinciana2`.`kdkegiatan` = `tb_kegiatan`.`kdkegiatan`)) left join `tb_subkegiatan` on(`tb_rinciana2`.`kdsubkegiatan` = `tb_subkegiatan`.`kdsubkegiatan`)) where `tb_a2`.`status` = 'Final' order by `tb_rinciana2`.`kdgabungan`,`tb_a2`.`tglvalidasi` ;

-- --------------------------------------------------------

--
-- Struktur untuk view `persyaratanspm_asli`
--
DROP TABLE IF EXISTS `persyaratanspm_asli`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `persyaratanspm_asli`  AS  select `tb_a2`.`nourut` AS `nourut`,`tb_a2`.`tahun` AS `tahun`,`tb_a2`.`nomora2` AS `nomora2`,`tb_a2`.`peruntukan` AS `peruntukan`,`tb_a2`.`keperluan` AS `keperluan`,`tb_a2`.`penerima` AS `penerima`,`tb_a2`.`jenisbelanja` AS `jenisbelanja`,`tb_a2`.`kodebagian` AS `kodebagian`,`tb_a2`.`kodegabungana2` AS `kodegabungana2`,`tb_a2`.`tglvalidasi` AS `tglvalidasi`,`tb_a2`.`status` AS `status`,`tb_rinciana2`.`jmlharga` AS `jmlharga`,`tb_rinciana2`.`ppn` AS `ppn`,`tb_rinciana2`.`pph` AS `pph`,`tb_rinciana2`.`daerah` AS `daerah`,`tb_rinciana2`.`jenispph` AS `jenispph`,`tb_rinciana2`.`kdgabungan` AS `kdgabungan`,`tb_kegiatan`.`kegiatan` AS `kegiatan`,`tb_subkegiatan`.`subkegiatan` AS `subkegiatan`,`tb_belanja`.`belanja` AS `belanja`,`tb_rinciana2`.`kdkegiatan` AS `kdkegiatan`,`tb_rinciana2`.`kdsubkegiatan` AS `kdsubkegiatan`,`tb_belanja`.`kdbelanja` AS `kdbelanja` from ((((`tb_a2` join `tb_rinciana2` on(`tb_a2`.`kodegabungana2` = `tb_rinciana2`.`kodegabungana2`)) join `tb_belanja` on(`tb_rinciana2`.`kdgabungan` = `tb_belanja`.`kdgabungan` and `tb_rinciana2`.`kdgabungan` = `tb_belanja`.`kdgabungan`)) join `tb_kegiatan` on(`tb_rinciana2`.`kdkegiatan` = `tb_kegiatan`.`kdkegiatan`)) join `tb_subkegiatan` on(`tb_rinciana2`.`kdsubkegiatan` = `tb_subkegiatan`.`kdsubkegiatan`)) where `tb_a2`.`status` = 'Final' order by `tb_rinciana2`.`kdgabungan`,`tb_a2`.`tglvalidasi` ;

-- --------------------------------------------------------

--
-- Struktur untuk view `persyaratanspm_copy`
--
DROP TABLE IF EXISTS `persyaratanspm_copy`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `persyaratanspm_copy`  AS  select `tb_a2`.`nourut` AS `nourut`,`tb_a2`.`tahun` AS `tahun`,`tb_a2`.`nomora2` AS `nomora2`,`tb_a2`.`peruntukan` AS `peruntukan`,`tb_a2`.`keperluan` AS `keperluan`,`tb_a2`.`penerima` AS `penerima`,`tb_a2`.`jenisbelanja` AS `jenisbelanja`,`tb_a2`.`kodebagian` AS `kodebagian`,`tb_a2`.`kodegabungana2` AS `kodegabungana2`,`tb_a2`.`tglvalidasi` AS `tglvalidasi`,`tb_a2`.`status` AS `status`,`tb_rinciana2`.`jmlharga` AS `jmlharga`,`tb_rinciana2`.`ppn` AS `ppn`,`tb_rinciana2`.`pph` AS `pph`,`tb_rinciana2`.`daerah` AS `daerah`,`tb_rinciana2`.`jenispph` AS `jenispph`,`tb_rinciana2`.`kdgabungan` AS `kdgabungan`,`tb_kegiatan`.`kegiatan` AS `kegiatan`,`tb_subkegiatan`.`subkegiatan` AS `subkegiatan`,`tb_belanja`.`belanja` AS `belanja`,`tb_rinciana2`.`kdkegiatan` AS `kdkegiatan`,`tb_rinciana2`.`kdsubkegiatan` AS `kdsubkegiatan`,`tb_belanja`.`kdbelanja` AS `kdbelanja` from ((((`tb_a2` join `tb_rinciana2` on(`tb_a2`.`kodegabungana2` = `tb_rinciana2`.`kodegabungana2`)) join `tb_belanja` on(`tb_rinciana2`.`kdgabungan` = `tb_belanja`.`kdgabungan` and `tb_rinciana2`.`kdgabungan` = `tb_belanja`.`kdgabungan`)) join `tb_kegiatan` on(`tb_rinciana2`.`kdkegiatan` = `tb_kegiatan`.`kdkegiatan`)) join `tb_subkegiatan` on(`tb_rinciana2`.`kdsubkegiatan` = `tb_subkegiatan`.`kdsubkegiatan`)) where `tb_a2`.`status` = 'Final' order by `tb_rinciana2`.`kdgabungan`,`tb_a2`.`tglvalidasi` ;

-- --------------------------------------------------------

--
-- Struktur untuk view `rekapbelanja`
--
DROP TABLE IF EXISTS `rekapbelanja`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `rekapbelanja`  AS  select `rekapsubkegiatan`.`tahun` AS `tahun`,`rekapsubkegiatan`.`kdkegiatan` AS `kdkegiatan`,`rekapsubkegiatan`.`kdsubkegiatan` AS `kdsubkegiatan`,`tb_dokumenpertahun`.`kdbelanja` AS `kdbelanja`,`tb_dokumenpertahun`.`belanja` AS `belanja`,`tb_dokumenpertahun`.`kdgabungan` AS `kdgabungan`,`tb_dokumenpertahun`.`tri1` AS `tri1`,`tb_dokumenpertahun`.`tri2` AS `tri2`,`tb_dokumenpertahun`.`tri3` AS `tri3`,`tb_dokumenpertahun`.`tri4` AS `tri4`,`rekapsubkegiatan`.`kode_user` AS `kode_user` from (`rekapsubkegiatan` join `tb_dokumenpertahun` on(`rekapsubkegiatan`.`tahun` = `tb_dokumenpertahun`.`tahun` and `rekapsubkegiatan`.`kdkegiatan` = `tb_dokumenpertahun`.`kdkegiatan` and `rekapsubkegiatan`.`kdsubkegiatan` = `tb_dokumenpertahun`.`kdsubkegiatan`)) group by `rekapsubkegiatan`.`kdkegiatan`,`rekapsubkegiatan`.`kdsubkegiatan` ;

-- --------------------------------------------------------

--
-- Struktur untuk view `rekapdokumenpertahun`
--
DROP TABLE IF EXISTS `rekapdokumenpertahun`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `rekapdokumenpertahun`  AS  select `tb_dokumenpertahun`.`nourut` AS `nourut`,`tb_dokumenpertahun`.`kdkegiatan` AS `kdkegiatan`,`tb_kegiatan`.`kegiatan` AS `kegiatan`,`tb_dokumenpertahun`.`kdsubkegiatan` AS `kdsubkegiatan`,`tb_subkegiatan`.`subkegiatan` AS `subkegiatan`,`tb_dokumenpertahun`.`kdbelanja` AS `kdbelanja`,`tb_belanja`.`belanja` AS `belanja`,`tb_dokumenpertahun`.`kdgabungan` AS `kdgabungan`,`tb_dokumenpertahun`.`tahun` AS `tahun`,`tb_dokumenpertahun`.`tri1` AS `tri1`,`tb_dokumenpertahun`.`tri2` AS `tri2`,`tb_dokumenpertahun`.`tri3` AS `tri3`,`tb_dokumenpertahun`.`tri4` AS `tri4` from (((`tb_dokumenpertahun` join `tb_kegiatan` on(`tb_dokumenpertahun`.`kdkegiatan` = `tb_kegiatan`.`kdkegiatan`)) join `tb_subkegiatan` on(`tb_dokumenpertahun`.`kdsubkegiatan` = `tb_subkegiatan`.`kdsubkegiatan`)) join `tb_belanja` on(`tb_dokumenpertahun`.`kdbelanja` = `tb_belanja`.`kdbelanja`)) ;

-- --------------------------------------------------------

--
-- Struktur untuk view `rekapkegiatan`
--
DROP TABLE IF EXISTS `rekapkegiatan`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `rekapkegiatan`  AS  select `tb_kegiatan`.`nourut` AS `nourut`,`tb_dokumenpertahun`.`kdkegiatan` AS `kdkegiatan`,`tb_kegiatan`.`kegiatan` AS `kegiatan`,`tb_hak_akses`.`kode_user` AS `kode_user`,`tb_hak_akses`.`tahun` AS `tahun` from ((`tb_dokumenpertahun` join `tb_hak_akses` on(`tb_dokumenpertahun`.`nourut` = `tb_hak_akses`.`kodebagian` and `tb_dokumenpertahun`.`tahun` = `tb_hak_akses`.`tahun`)) join `tb_kegiatan` on(`tb_dokumenpertahun`.`kdkegiatan` = `tb_kegiatan`.`kdkegiatan`)) group by `tb_dokumenpertahun`.`kdkegiatan` ;

-- --------------------------------------------------------

--
-- Struktur untuk view `rekapnominalperbidang`
--
DROP TABLE IF EXISTS `rekapnominalperbidang`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `rekapnominalperbidang`  AS  select `linkmaster2`.`nourut` AS `nourut`,sum(`tb_rinciana2`.`jmlharga`) AS `jumlahharga`,sum(`tb_rinciana2`.`ppn`) AS `jumlahppn`,sum(`tb_rinciana2`.`pph`) AS `jumlahpph`,sum(`tb_rinciana2`.`daerah`) AS `jumlahdaerah`,`tb_rinciana2`.`kode_user` AS `kode_user`,`tb_rinciana2`.`tahun` AS `tahun`,`linkmaster2`.`kdbidang` AS `kdbidang`,`tb_rinciana2`.`kdkegiatan` AS `kdkegiatan`,`tb_rinciana2`.`kdsubkegiatan` AS `kdsubkegiatan`,`tb_rinciana2`.`kdbelanja` AS `kdbelanja`,`linkmaster2`.`tri1` AS `tri1`,`linkmaster2`.`tri2` AS `tri2`,`linkmaster2`.`tri3` AS `tri3`,`linkmaster2`.`tri4` AS `tri4`,`tb_bagian`.`bagian` AS `bagian` from ((`linkmaster2` join `tb_rinciana2` on(`linkmaster2`.`kode_user` = `tb_rinciana2`.`kode_user` and `linkmaster2`.`tahun` = `tb_rinciana2`.`tahun` and `linkmaster2`.`kdkegiatan` = `tb_rinciana2`.`kdkegiatan` and `linkmaster2`.`kdsubkegiatan` = `tb_rinciana2`.`kdsubkegiatan` and `linkmaster2`.`kdbelanja` = `tb_rinciana2`.`kdbelanja`)) join `tb_bagian` on(`linkmaster2`.`kdbidang` = `tb_bagian`.`kodebagian`)) group by `linkmaster2`.`kdkegiatan`,`linkmaster2`.`kdsubkegiatan`,`linkmaster2`.`kdbelanja` ;

-- --------------------------------------------------------

--
-- Struktur untuk view `rekaprinciana2`
--
DROP TABLE IF EXISTS `rekaprinciana2`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `rekaprinciana2`  AS  select `tb_rinciana2`.`tahun` AS `tahun`,`tb_rinciana2`.`jmlharga` AS `jmlharga`,`tb_rinciana2`.`ppn` AS `ppn`,`tb_rinciana2`.`pph` AS `pph`,`tb_rinciana2`.`jenispph` AS `jenispph`,`tb_a2`.`kodegabungana2` AS `kodegabungana2`,`tb_a2`.`peruntukan` AS `peruntukan`,`tb_a2`.`keperluan` AS `keperluan`,`tb_a2`.`nomora2` AS `nomora2`,`tb_a2`.`jenisbelanja` AS `jenisbelanja`,`tb_a2`.`kodebagian` AS `kodebagian`,`tb_a2`.`tglvalidasi` AS `tglvalidasi`,`tb_a2`.`status` AS `status`,`tb_rinciana2`.`kdgabungan` AS `kdgabungan`,`tb_rinciana2`.`kdsubkegiatan` AS `kdsubkegiatan` from (`tb_rinciana2` left join `tb_a2` on(`tb_rinciana2`.`kodegabungana2` = `tb_a2`.`kodegabungana2`)) ;

-- --------------------------------------------------------

--
-- Struktur untuk view `rekapsubkegiatan`
--
DROP TABLE IF EXISTS `rekapsubkegiatan`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `rekapsubkegiatan`  AS  select `userbkd`.`kode_user` AS `kode_user`,`tb_hak_akses`.`tahun` AS `tahun`,`tb_dokumenpertahun`.`kdkegiatan` AS `kdkegiatan`,`tb_dokumenpertahun`.`kdsubkegiatan` AS `kdsubkegiatan`,`tb_subkegiatan`.`subkegiatan` AS `subkegiatan` from (((`userbkd` join `tb_hak_akses` on(`userbkd`.`kode_user` = `tb_hak_akses`.`kode_user`)) join `tb_dokumenpertahun` on(`tb_hak_akses`.`tahun` = `tb_dokumenpertahun`.`tahun` and '' = '')) join `tb_subkegiatan` on(`tb_dokumenpertahun`.`kdkegiatan` = `tb_subkegiatan`.`kdkegiatan`)) group by `tb_dokumenpertahun`.`kdkegiatan` ;

-- --------------------------------------------------------

--
-- Struktur untuk view `sumkegiatan`
--
DROP TABLE IF EXISTS `sumkegiatan`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `sumkegiatan`  AS  select `jenisgu2`.`nourut` AS `nourut`,`jenisgu2`.`tahun` AS `tahun`,`jenisgu2`.`nomora2` AS `nomora2`,`jenisgu2`.`peruntukan` AS `peruntukan`,`jenisgu2`.`keperluan` AS `keperluan`,`jenisgu2`.`penerima` AS `penerima`,`jenisgu2`.`jenisbelanja` AS `jenisbelanja`,`jenisgu2`.`kodebagian` AS `kodebagian`,`jenisgu2`.`kodegabungana2` AS `kodegabungana2`,`jenisgu2`.`tglvalidasi` AS `tglvalidasi`,`jenisgu2`.`status` AS `status`,`jenisgu2`.`jmlharga` AS `jmlharga`,`jenisgu2`.`ppn` AS `ppn`,`jenisgu2`.`pph` AS `pph`,`jenisgu2`.`daerah` AS `daerah`,`jenisgu2`.`jenispph` AS `jenispph`,`jenisgu2`.`kdgabungan` AS `kdgabungan`,`jenisgu2`.`kdkegiatan` AS `kdkegiatan`,`jenisgu2`.`kdsubkegiatan` AS `kdsubkegiatan`,`jenisgu2`.`kdbelanja` AS `kdbelanja`,`tb_dokumenpertahun`.`tri1` AS `tri1`,`tb_dokumenpertahun`.`tri2` AS `tri2`,`tb_dokumenpertahun`.`tri3` AS `tri3`,`tb_dokumenpertahun`.`tri4` AS `tri4` from (`jenisgu2` join `tb_dokumenpertahun` on(`jenisgu2`.`kdgabungan` = `tb_dokumenpertahun`.`kdgabungan` and `jenisgu2`.`tahun` = `tb_dokumenpertahun`.`tahun`)) group by `jenisgu2`.`kdgabungan` ;

-- --------------------------------------------------------

--
-- Struktur untuk view `viebukukas`
--
DROP TABLE IF EXISTS `viebukukas`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `viebukukas`  AS  select `tb_bku`.`tglvalidasi` AS `tglvalidasi`,`tb_bku`.`nomora2` AS `nomora2`,`tb_bku`.`keperluan` AS `keperluan`,`tb_bku2`.`terima` AS `terima`,`tb_bku2`.`keluar` AS `keluar`,`tb_bku2`.`saldo` AS `saldo`,`tb_bku`.`terima` AS `terimaasli`,`tb_bku`.`keluar` AS `keluarasli`,`tb_bku`.`saldo` AS `saldoasli`,`tb_bku2`.`koderek` AS `koderek`,`tb_bku2`.`nourut` AS `nourut` from (`tb_bku` join `tb_bku2` on(`tb_bku`.`nomora2` = `tb_bku2`.`nomora2`)) ;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tb_a2`
--
ALTER TABLE `tb_a2`
  ADD PRIMARY KEY (`nourut`);

--
-- Indeks untuk tabel `tb_bagian`
--
ALTER TABLE `tb_bagian`
  ADD PRIMARY KEY (`kodebagian`);

--
-- Indeks untuk tabel `tb_belanja`
--
ALTER TABLE `tb_belanja`
  ADD PRIMARY KEY (`nourut`);

--
-- Indeks untuk tabel `tb_bku`
--
ALTER TABLE `tb_bku`
  ADD PRIMARY KEY (`nourut`);

--
-- Indeks untuk tabel `tb_bku2`
--
ALTER TABLE `tb_bku2`
  ADD PRIMARY KEY (`nourut`);

--
-- Indeks untuk tabel `tb_bku2_pajak`
--
ALTER TABLE `tb_bku2_pajak`
  ADD PRIMARY KEY (`nourut`);

--
-- Indeks untuk tabel `tb_bku_lama`
--
ALTER TABLE `tb_bku_lama`
  ADD PRIMARY KEY (`nourut`);

--
-- Indeks untuk tabel `tb_dokumenpertahun`
--
ALTER TABLE `tb_dokumenpertahun`
  ADD PRIMARY KEY (`nourut`);

--
-- Indeks untuk tabel `tb_dpa`
--
ALTER TABLE `tb_dpa`
  ADD PRIMARY KEY (`nourut`);

--
-- Indeks untuk tabel `tb_hak_akses`
--
ALTER TABLE `tb_hak_akses`
  ADD PRIMARY KEY (`nourut`);

--
-- Indeks untuk tabel `tb_jenisbelanja`
--
ALTER TABLE `tb_jenisbelanja`
  ADD PRIMARY KEY (`nourut`);

--
-- Indeks untuk tabel `tb_kegiatan`
--
ALTER TABLE `tb_kegiatan`
  ADD PRIMARY KEY (`nourut`);

--
-- Indeks untuk tabel `tb_lampirana2`
--
ALTER TABLE `tb_lampirana2`
  ADD PRIMARY KEY (`nourut`);

--
-- Indeks untuk tabel `tb_pemeriksa`
--
ALTER TABLE `tb_pemeriksa`
  ADD PRIMARY KEY (`nourut`);

--
-- Indeks untuk tabel `tb_peruntukan`
--
ALTER TABLE `tb_peruntukan`
  ADD PRIMARY KEY (`nourut`);

--
-- Indeks untuk tabel `tb_pns`
--
ALTER TABLE `tb_pns`
  ADD PRIMARY KEY (`nourut`);

--
-- Indeks untuk tabel `tb_pph`
--
ALTER TABLE `tb_pph`
  ADD PRIMARY KEY (`nourut`);

--
-- Indeks untuk tabel `tb_pptk`
--
ALTER TABLE `tb_pptk`
  ADD PRIMARY KEY (`nourut`);

--
-- Indeks untuk tabel `tb_rinciana2`
--
ALTER TABLE `tb_rinciana2`
  ADD PRIMARY KEY (`nourut`);

--
-- Indeks untuk tabel `tb_saldo`
--
ALTER TABLE `tb_saldo`
  ADD PRIMARY KEY (`nourut`);

--
-- Indeks untuk tabel `tb_spm`
--
ALTER TABLE `tb_spm`
  ADD PRIMARY KEY (`nourut`);

--
-- Indeks untuk tabel `tb_sts`
--
ALTER TABLE `tb_sts`
  ADD PRIMARY KEY (`nourut`);

--
-- Indeks untuk tabel `tb_subkegiatan`
--
ALTER TABLE `tb_subkegiatan`
  ADD PRIMARY KEY (`nourut`);

--
-- Indeks untuk tabel `tb_tahun`
--
ALTER TABLE `tb_tahun`
  ADD PRIMARY KEY (`nourut`);

--
-- Indeks untuk tabel `tb_terbilang`
--
ALTER TABLE `tb_terbilang`
  ADD PRIMARY KEY (`nourut`);

--
-- Indeks untuk tabel `userbkd`
--
ALTER TABLE `userbkd`
  ADD PRIMARY KEY (`kode_user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tb_a2`
--
ALTER TABLE `tb_a2`
  MODIFY `nourut` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1860;

--
-- AUTO_INCREMENT untuk tabel `tb_belanja`
--
ALTER TABLE `tb_belanja`
  MODIFY `nourut` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=343;

--
-- AUTO_INCREMENT untuk tabel `tb_bku`
--
ALTER TABLE `tb_bku`
  MODIFY `nourut` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=926;

--
-- AUTO_INCREMENT untuk tabel `tb_bku2`
--
ALTER TABLE `tb_bku2`
  MODIFY `nourut` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT untuk tabel `tb_bku2_pajak`
--
ALTER TABLE `tb_bku2_pajak`
  MODIFY `nourut` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1530;

--
-- AUTO_INCREMENT untuk tabel `tb_bku_lama`
--
ALTER TABLE `tb_bku_lama`
  MODIFY `nourut` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2460;

--
-- AUTO_INCREMENT untuk tabel `tb_dokumenpertahun`
--
ALTER TABLE `tb_dokumenpertahun`
  MODIFY `nourut` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=699;

--
-- AUTO_INCREMENT untuk tabel `tb_dpa`
--
ALTER TABLE `tb_dpa`
  MODIFY `nourut` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `tb_hak_akses`
--
ALTER TABLE `tb_hak_akses`
  MODIFY `nourut` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=957;

--
-- AUTO_INCREMENT untuk tabel `tb_jenisbelanja`
--
ALTER TABLE `tb_jenisbelanja`
  MODIFY `nourut` int(2) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `tb_kegiatan`
--
ALTER TABLE `tb_kegiatan`
  MODIFY `nourut` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT untuk tabel `tb_lampirana2`
--
ALTER TABLE `tb_lampirana2`
  MODIFY `nourut` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3353;

--
-- AUTO_INCREMENT untuk tabel `tb_pemeriksa`
--
ALTER TABLE `tb_pemeriksa`
  MODIFY `nourut` int(2) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `tb_peruntukan`
--
ALTER TABLE `tb_peruntukan`
  MODIFY `nourut` int(2) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `tb_pns`
--
ALTER TABLE `tb_pns`
  MODIFY `nourut` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=252;

--
-- AUTO_INCREMENT untuk tabel `tb_pph`
--
ALTER TABLE `tb_pph`
  MODIFY `nourut` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `tb_pptk`
--
ALTER TABLE `tb_pptk`
  MODIFY `nourut` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `tb_rinciana2`
--
ALTER TABLE `tb_rinciana2`
  MODIFY `nourut` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2282;

--
-- AUTO_INCREMENT untuk tabel `tb_saldo`
--
ALTER TABLE `tb_saldo`
  MODIFY `nourut` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;

--
-- AUTO_INCREMENT untuk tabel `tb_spm`
--
ALTER TABLE `tb_spm`
  MODIFY `nourut` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=350;

--
-- AUTO_INCREMENT untuk tabel `tb_sts`
--
ALTER TABLE `tb_sts`
  MODIFY `nourut` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3254;

--
-- AUTO_INCREMENT untuk tabel `tb_subkegiatan`
--
ALTER TABLE `tb_subkegiatan`
  MODIFY `nourut` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT untuk tabel `tb_tahun`
--
ALTER TABLE `tb_tahun`
  MODIFY `nourut` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `tb_terbilang`
--
ALTER TABLE `tb_terbilang`
  MODIFY `nourut` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `userbkd`
--
ALTER TABLE `userbkd`
  MODIFY `kode_user` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
