# GhostNet

A fictional hacking-puzzle game about staying anonymous. You pick an alias, solve cipher/log/decoding puzzles, and every mistake raises your **exposure**. Hit 100% and your hidden identity is revealed.

All puzzles are harmless in-game riddles. There is no real hacking code here.

## Stack
- **Java + XML**: console edition, missions loaded from `java/missions.xml`
- **PHP + SQL + CSS**: web edition (SQLite via PDO), schema in `web/schema.sql`

## Run the console version
```bash
cd java
mkdir -p out && javac -d out src/ghostnet/*.java
java -cp out ghostnet.Main missions.xml
```

## Run the web version
```bash
cd web
php -S localhost:8000
```
Open http://localhost:8000 (needs PHP with the `pdo_sqlite` extension).

## Ideas to extend
Android client (XML layouts), leaderboard table, timed missions, more puzzle types.
