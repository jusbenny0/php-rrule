import org.dmfs.rfc5545.*; import org.dmfs.rfc5545.recur.*;
public class J{public static void main(String[] a)throws Exception{for(String r:new String[]{"FREQ=YEARLY;BYWEEKNO=52;BYDAY=SA,SU;WKST=MO","FREQ=YEARLY;BYWEEKNO=53;BYDAY=SA,SU;WKST=MO","FREQ=YEARLY;BYWEEKNO=52;BYDAY=SA;WKST=SU","FREQ=YEARLY;BYWEEKNO=53;BYDAY=SA;WKST=SU"}){
RecurrenceRuleIterator i=new RecurrenceRule(r).iterator(new DateTime(2021,0,1));System.out.print("lib-recur "+r+":");for(int k=0;k<8&&i.hasNext();k++)System.out.print(" "+i.nextDateTime());System.out.println();}}}
