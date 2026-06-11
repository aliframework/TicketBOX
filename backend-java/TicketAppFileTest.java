import org.junit.jupiter.api.*;

public class TicketAppFileTest {

    @BeforeEach
    void setUp() {
        System.out.println("Seed data berhasil dipulihkan");
    }

    @Test
    void test1() {
        System.out.println("TEST 1");
    }

    @Test
    void test2() {
        System.out.println("TEST 2");
    }

    @AfterEach
    void tearDown() {
    System.out.println("Data transaksi dibersihkan");
    }
}