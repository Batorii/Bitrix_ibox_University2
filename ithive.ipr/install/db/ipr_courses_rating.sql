create table if not exists ipr_courses_rating (
  `ID` int(11) NOT NULL key auto_increment,
  `USER_ID` int(11),
  `COURSE_ID` int(11),
  `SCORE` int(11),
  `VOTING_DATE` DATETIME NOT NULL
);