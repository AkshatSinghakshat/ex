import java.util.*;

public class main {
   public static void main(String[] args) {
      Scanner sc = new Scanner(System.in);
      System.out.println("enter number 1 ");
      int age = sc.nextInt();
      if (age >= 18) {
         System.out.println("is adult");
      } else {
         System.out.println("not");
      }

   }

}