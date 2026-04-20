CREATE TABLE IF NOT EXISTS `ithive_learn_answer` (
  `ID` int(11) NOT NULL,
  `ANSWER_ID` int(11),
  `FILE_ONE_ID` int(11),
  `FILE_TWO_ID` int(11),
  `DESC_INPUT` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=1;

ALTER TABLE `ithive_learn_answer`
  ADD PRIMARY KEY (`ID`);
 
ALTER TABLE `ithive_learn_answer`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT;