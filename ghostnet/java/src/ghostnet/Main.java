package ghostnet;

import java.util.List;
import java.util.Scanner;

/** GhostNet (console edition): solve puzzles without letting the trace reach 100%. */
public class Main {
    public static void main(String[] args) throws Exception {
        String path = args.length > 0 ? args[0] : "missions.xml";
        List<Mission> missions = MissionLoader.load(path);
        Scanner in = new Scanner(System.in);

        System.out.println("=== GHOSTNET ===");
        System.out.print("Choose your alias (your real identity stays hidden): ");
        String alias = in.nextLine().trim();
        if (alias.isEmpty()) alias = "anon";

        int exposure = 0;
        for (Mission m : missions) {
            System.out.printf("%n[%s] Mission %d: %s%n%s%n", alias, m.id, m.title, m.briefing);
            boolean solved = false;
            while (!solved) {
                System.out.printf("Exposure %d%% > answer (or 'hint'): ", exposure);
                String a = in.nextLine().trim().toLowerCase();
                if (a.equals("hint")) { System.out.println("Hint: " + m.hint); exposure += 5; }
                else if (a.equals(m.answer)) { System.out.println("Access granted."); solved = true; }
                else { System.out.println("Wrong. The trace tightens."); exposure += m.trace / 2; }
                if (exposure >= 100) {
                    System.out.println("\nTRACE COMPLETE. " + alias + " has been unmasked. GAME OVER.");
                    return;
                }
            }
        }
        System.out.println("\nAll missions complete. " + alias + " vanishes into the network. YOU WIN.");
    }
}
