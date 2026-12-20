package ghostnet;

public class Mission {
    public final int id;
    public final String title, briefing, answer, hint;
    public final int trace;

    public Mission(int id, String title, int trace, String briefing, String answer, String hint) {
        this.id = id; this.title = title; this.trace = trace;
        this.briefing = briefing; this.answer = answer; this.hint = hint;
    }
}
