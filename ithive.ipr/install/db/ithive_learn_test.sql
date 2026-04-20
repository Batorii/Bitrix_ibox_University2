CREATE TABLE IF NOT EXISTS `ithive_learn_test` (
  `ID` int(11) NOT NULL,
  `TEST_ID` int(11),
  `REQUIRED_TEST` varchar(1),
  `LEARNING_ID` int(11)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=1;

ALTER TABLE `ithive_learn_test`
  ADD PRIMARY KEY (`ID`);
 
ALTER TABLE `ithive_learn_test`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT;