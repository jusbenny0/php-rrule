#include <libical/ical.h>
#include <stdio.h>
int main(void){const char*r[]={"FREQ=YEARLY;BYWEEKNO=52;BYDAY=SA,SU;WKST=MO","FREQ=YEARLY;BYWEEKNO=53;BYDAY=SA,SU;WKST=MO","FREQ=YEARLY;BYWEEKNO=52;BYDAY=SA;WKST=SU","FREQ=YEARLY;BYWEEKNO=53;BYDAY=SA;WKST=SU"};
for(int i=0;i<4;i++){struct icalrecurrencetype t=icalrecurrencetype_from_string(r[i]);icalrecur_iterator*it=icalrecur_iterator_new(t,icaltime_from_string("20210101"));printf("libical %s:",r[i]);
for(int k=0;k<12;k++){struct icaltimetype x=icalrecur_iterator_next(it);if(icaltime_is_null_time(x))break;printf(" %s",icaltime_as_ical_string(x));}puts("");icalrecur_iterator_free(it);}return 0;}
