CREATE TABLE IF NOT EXISTS `ithive_learn_question` (
  `ID` int(11) NOT NULL,
  `QUESTION_ID` int(11),
  `QUESTION_TYPE` varchar(1)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=1;

ALTER TABLE `ithive_learn_question`
  ADD PRIMARY KEY (`ID`);
 
ALTER TABLE `ithive_learn_question`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT;