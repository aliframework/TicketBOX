import org.junit.jupiter.api.Test;
import static org.junit.jupiter.api.Assertions.*;

public class TicketAppTest {

    @Test
    void testVipMember() {

        double total = 2500000;
        total = total * 0.8;
        total = total - 150000;

        assertEquals(1850000, total);
    }

    @Test
    void testVipNonMember() {

        double total = 2500000;
        total = total * 0.8;

        assertEquals(2000000, total);
    }
}