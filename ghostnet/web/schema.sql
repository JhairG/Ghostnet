CREATE TABLE IF NOT EXISTS players (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  alias TEXT NOT NULL UNIQUE,
  exposure INTEGER NOT NULL DEFAULT 0,
  current_mission INTEGER NOT NULL DEFAULT 1,
  created_at TEXT DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS missions (
  id INTEGER PRIMARY KEY,
  title TEXT NOT NULL,
  briefing TEXT NOT NULL,
  answer TEXT NOT NULL,
  hint TEXT NOT NULL,
  trace INTEGER NOT NULL
);

INSERT OR IGNORE INTO missions VALUES
 (1,'Dead Drop','A fixer left a note: "Wkh sdvvzrug lv jkrvw". Caesar cipher, shift 3. What is the last word?','ghost','Shift every letter back by 3.',20),
 (2,'Log Dive','Log: "user=anon_7 action=login ip=10.0.0.5 status=OK token=NIGHTFALL". What is the token?','nightfall','Look for token=',25),
 (3,'Binary Whisper','Decode the ASCII word: 01001101 01001001 01010010 01001001 01001111 01001110','mirion','01001101 is 77, the letter M.',30),
 (4,'Mask Check','Aliases: VOID, ECHO, SHADE. Your safe mask has exactly 4 letters and contains the letter V. Which one?','void','Only two have 4 letters. One has a V.',35);
