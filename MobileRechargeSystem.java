import java.util.Scanner;
 
class MobileRecharge {
 //encapulation
 //data members 
    private String mobileNumber;
    private String lastPlan;
    private int totalRecharge;
    private int rechargeCount;
 
    // Constructor
    MobileRecharge(String number) {
        mobileNumber = number;
        lastPlan = "No recharge yet";
        totalRecharge = 0;
        rechargeCount = 0;
    }
 
    // Display recharge plans
    void displayPlans() {
        System.out.println("\n--- AVAILABLE RECHARGE PLANS ---");
        System.out.println("1. Rs.199 - 1GB Data per Day");
        System.out.println("2. Rs.299 - 1.5GB Data per Day");
        System.out.println("3. Rs.399 - 2GB Data per Day");
    }
 
    // Recharge mobile
    void recharge(int choice) {
        switch (choice) {
            case 1:
                lastPlan = "Rs.199 - 1GB Data per Day";
                totalRecharge += 199;
                break;
 
            case 2:
                lastPlan = "Rs.299 - 1.5GB Data per Day";
                totalRecharge += 299;
                break;
 
            case 3:
                lastPlan = "Rs.399 - 2GB Data per Day";
                totalRecharge += 399;
                break;
 
            default:
                System.out.println("Invalid recharge plan!");
                return;
        }
 
        rechargeCount++;
        System.out.println("\nRecharge Successful!");
        System.out.println("Mobile Number: " + mobileNumber);
        System.out.println("Selected Plan: " + lastPlan);
    }
 
    // Display recharge details
    void displayDetails() {
        System.out.println("\n--- RECHARGE DETAILS ---");
        System.out.println("Mobile Number: " + mobileNumber);
        System.out.println("Last Recharge: " + lastPlan);
        System.out.println("Total Recharge Amount: Rs." + totalRecharge);
        System.out.println("Number of Recharges: " + rechargeCount);
    }
}
 
public class MobileRechargeSystem {
 
    public static void main(String[] args) {
        Scanner sc = new Scanner(System.in);
        String number;
 
        // Validate mobile number
        while (true) {
            System.out.print("Enter 10-digit Mobile Number: ");
            number = sc.nextLine();
 
            if (number.matches("[0-9]{10}")) {
                break;
            } else {
                System.out.println("Invalid mobile number! Try again.");
            }
        }
 
        // Create object
        MobileRecharge m = new MobileRecharge(number);
        int choice = 0;
 
        do {
            System.out.println("\n===== MOBILE RECHARGE SYSTEM =====");
            System.out.println("1. View Recharge Plans");
            System.out.println("2. Recharge Mobile");
            System.out.println("3. View Recharge Details");
            System.out.println("4. Exit");
            System.out.print("Enter your choice: ");
 
            String input = sc.nextLine();
 
            try {
                choice = Integer.parseInt(input);
            } catch (NumberFormatException e) {
                System.out.println("Invalid input! Enter a number.");
                continue;
            }
 
            switch (choice) {
                case 1:
                    m.displayPlans();
                    break;
 
                case 2:
                    m.displayPlans();
                    System.out.print("Select a recharge plan: ");
                    String planInput = sc.nextLine();
 
                    try {
                        int plan = Integer.parseInt(planInput);
                        m.recharge(plan);
                    } catch (NumberFormatException e) {
                        System.out.println("Invalid input! Enter a number.");
                    }
                    break;
 
                case 3:
                    m.displayDetails();
                    break;
 
                case 4:
                    System.out.println("Thank you for using Mobile Recharge System!");
                    break;
 
                default:
                    System.out.println("Invalid choice! Please try again.");
            }
 
        } while (choice != 4);
 
        sc.close();
    }
}