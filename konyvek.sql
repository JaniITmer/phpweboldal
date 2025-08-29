-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Gép: 127.0.0.1
-- Létrehozás ideje: 2023. Máj 17. 22:51
-- Kiszolgáló verziója: 10.4.27-MariaDB
-- PHP verzió: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Adatbázis: `konyvek`
--
CREATE DATABASE 'konyvek'
-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `konyvek`
--

CREATE TABLE `konyvek` (
  `id` int(11) NOT NULL,
  `cim` varchar(255) NOT NULL,
  `hossz` int(11) NOT NULL,
  `kategoria` varchar(255) NOT NULL,
  `borito` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_hungarian_ci;

--
-- A tábla adatainak kiíratása `konyvek`
--

INSERT INTO `konyvek` (`id`, `cim`, `hossz`, `kategoria`, `borito`) VALUES
(60, 'predator', 123423423, '18', 'https://www.prime1studio.com/media/catalog/product/cache/1/small_image/460x460/9df78eab33525d08d6e5fb8d27136e95/p/b/pbpr-02_face.jpg'),
(61, 'alien', 124, '17', 'https://storage.googleapis.com/pod_public/750/123859.jpg');

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `kategoria`
--

CREATE TABLE `kategoria` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_hungarian_ci;

--
-- A tábla adatainak kiíratása `kategoria`
--

INSERT INTO `kategoria` (`id`, `name`) VALUES
(17, 'kaland'),
(18, 'sci-fi'),
(19, 'ponyva'),
(20, 'poén'),
(21, '﻿Akció'),
(22, 'Áldokumentum'),
(23, 'Animációs'),
(24, 'Horror'),
(25, '﻿Mese');

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `sawkonyv`
--

CREATE TABLE `sawkonyv` (
  `id` int(11) NOT NULL,
  `ud` int(11) NOT NULL,
  `fid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_hungarian_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `kepregenyek`
--

CREATE TABLE `kepregenyek` (
  `id` int(11) NOT NULL,
  `cim` varchar(255) NOT NULL,
  `evad` int(11) NOT NULL,
  `episode` int(11) NOT NULL,
  `kategoria` varchar(255) NOT NULL,
  `borito` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_hungarian_ci;

--
-- A tábla adatainak kiíratása `kepregenyek`
--

INSERT INTO `kepregenyek` (`id`, `cim`, `evad`, `episode`, `kategoria`, `borito`) VALUES
(6, 'aliennn', 12, 12, '19', 'https://storage.googleapis.com/pod_public/750/123859.jpg'),
(7, 'Piroska', 14, 14, '25', 'https://storage.googleapis.com/pod_public/750/123859.jpg');

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `permission` varchar(5) NOT NULL,
  `profil` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_hungarian_ci;

--
-- A tábla adatainak kiíratása `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `permission`, `profil`) VALUES
(7, 'kristof', '7815696ecbf1c96e6894b779456d330e', 'asd@gmail.com', 'user', 'profil_kepek/006.jpg'),
(20, 'kristof1', '7815696ecbf1c96e6894b779456d330e', 'admin@gmail.com', 'admin', 'profil_kepek/007.jpg');

--
-- Indexek a kiírt táblákhoz
--

--
-- A tábla indexei `konyvek`
--
ALTER TABLE `konyvek`
  ADD PRIMARY KEY (`id`);

--
-- A tábla indexei `kategoria`
--
ALTER TABLE `kategoria`
  ADD PRIMARY KEY (`id`);

--
-- A tábla indexei `sawkonyv`
--
ALTER TABLE `sawkonyv`
  ADD PRIMARY KEY (`id`);

--
-- A tábla indexei `kepregenyek`
--
ALTER TABLE `kepregenyek`
  ADD PRIMARY KEY (`id`);

--
-- A tábla indexei `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- A kiírt táblák AUTO_INCREMENT értéke
--

--
-- AUTO_INCREMENT a táblához `konyvek`
--
ALTER TABLE `konyvek`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT a táblához `kategoria`
--
ALTER TABLE `kategoria`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT a táblához `sawkonyv`
--
ALTER TABLE `sawkonyv`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `kepregenyek`
--
ALTER TABLE `kepregenyek`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT a táblához `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
