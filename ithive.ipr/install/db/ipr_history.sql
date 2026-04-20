CREATE TABLE IF NOT EXISTS `ipr_history` (
  `ID` int(11) NOT NULL,
  `ID_USER` int(11),
  `ID_IPR` int(11),
  `ID_ELEMENT` int(11),
  `TYPE_ELEMENT` varchar(20),
  `EVENT` varchar(20),
  `PROP` text,
  `CODE_PROP`	varchar(20),
  `BEFORE` text,
  `AFTER` text,
  `NOTE` text,
  `CREATED` datetime
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=1;

ALTER TABLE `ipr_history`
  ADD PRIMARY KEY (`ID`);
 
ALTER TABLE `ipr_history`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT;