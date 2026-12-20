package ghostnet;

import java.io.File;
import java.util.ArrayList;
import java.util.List;
import javax.xml.parsers.DocumentBuilderFactory;
import org.w3c.dom.Document;
import org.w3c.dom.Element;
import org.w3c.dom.NodeList;

public class MissionLoader {
    public static List<Mission> load(String path) throws Exception {
        Document doc = DocumentBuilderFactory.newInstance().newDocumentBuilder().parse(new File(path));
        NodeList nodes = doc.getElementsByTagName("mission");
        List<Mission> list = new ArrayList<>();
        for (int i = 0; i < nodes.getLength(); i++) {
            Element e = (Element) nodes.item(i);
            list.add(new Mission(
                Integer.parseInt(e.getAttribute("id")),
                e.getAttribute("title"),
                Integer.parseInt(e.getAttribute("trace")),
                text(e, "briefing"), text(e, "answer"), text(e, "hint")));
        }
        return list;
    }

    private static String text(Element e, String tag) {
        return e.getElementsByTagName(tag).item(0).getTextContent().trim();
    }
}
