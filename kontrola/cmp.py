# independent oracle: week = 7 days from WKST, belongs to the year that holds >=4 of its days
import sys, datetime as D
from collections import Counter, defaultdict
names=dict(MO=0,TU=1,WE=2,TH=3,FR=4,SA=5,SU=6)
wk,fr,to=sys.argv[1],int(sys.argv[2]),int(sys.argv[3]); w=names[wk]; one=D.timedelta(1)
start=D.date(fr-2,1,1); 
while start.weekday()!=w: start+=one
info={}; weeks=[]; s=start
while s.year<=to+2:
    ds=[s+one*k for k in range(7)]; y=Counter(d.year for d in ds).most_common(1)[0][0]
    weeks.append((y,ds)); s+=one*7
by=defaultdict(list)
for y,ds in weeks: by[y].append(ds)
for y,l in by.items():
    if fr-1<=y<=to+1:
        for i,ds in enumerate(l,1):
            for d in ds:
                info[d]=(i,i-len(l)-1)
                if wk=='MO': assert d.isocalendar()[:2]==(y,i)
days=defaultdict(list)
for d in sorted(info): days[d.year].append(d)
def oracle(k):
    _,n,bd,bm,sp,it=k.split('|'); n={int(x) for x in n.split(',')}
    bd={names[x] for x in bd.split(',')} if bd else None; bm={int(x) for x in bm.split(',')} if bm else None
    out=[]
    for y in range(fr,to+1,int(it)):
        s=[d for d in days[y] if (info[d][0] in n or info[d][1] in n) and (not bd or d.weekday() in bd) and (not bm or d.month in bm)]
        if sp: s=[s[i] for i in sorted({(int(p)-1 if int(p)>0 else len(s)+int(p)) for p in sp.split(',')}) if 0<=i<len(s)]
        out+=s
    return [d.isoformat() for d in out]
def load(p):
    g,a={},{}
    for l in open(p):
        k,v=l.rstrip('\n').split('\t')
        if k.endswith('#api'): a[k]=int(v)
        else: g[k]=v.split()
    return g,a
B,ba=load('base.txt'); F,fa=load('fix.txt'); assert B.keys()==F.keys()
c=Counter(); left=Counter(); ex=[]; wrongn=Counter()
for k in B:
    o=oracle(k); b=set(B[k])^set(o); f=set(F[k])^set(o); c['rules']+=1; c['dates']+=len(o)
    c['base bad rules']+=b!=set(); c['fix bad rules']+=f!=set(); c['base wrong dates']+=len(b); c['fix wrong dates']+=len(f)
    c['changed rules']+=B[k]!=F[k]; c['unsorted/dup']+=F[k]!=sorted(set(F[k]))
    c['NEWLY WRONG dates']+=len(f-b)
    if f-b: ex.append((k,sorted(f-b)[:4]))
    if f: left[k.split('|')[1]]+=1
    for d in f: c['fix wrong in month '+d[5:7]]+=1
print(wk,dict(c)); print('fix bad rules by BYWEEKNO',dict(left)); print('newly wrong',len(ex),ex[:12])
print('api: rules',len(fa),'base bad',sum(v>0 for v in ba.values()),'fix bad',sum(v>0 for v in fa.values()), [k for k,v in fa.items() if v][:6])
# python-dateutil on plain rules
from dateutil import rrule as R
import dateutil
for n in (1,52,53,-1,-52,-53):
    g=[x.date().isoformat() for x in R.rrule(R.YEARLY,wkst=w,byweekno=n,dtstart=D.datetime(fr,1,1),until=D.datetime(to,12,31))]
    k=f'{wk}|{n}||||1'; print('dateutil',dateutil.__version__,n,'==base',g==B[k],'==fix',g==F[k],'==oracle',g==oracle(k))
cl=Counter(); odd=[]
for k in F:
    n=k.split('|')[1]
    if n in('-52','-53'): 
        if B[k]!=F[k]: cl['-52/-53 changed by fix']+=1
        continue
    o=oracle(k)
    if F[k]!=o:
        it=int(k.split('|')[5]); L=F[k]; pre=o[:len(L)]==L
        gap=(int(o[len(L)][:4])-int(L[-1][:4] if L else fr))//it if pre and len(L)<len(o) else None
        cl['truncated only' if pre else 'OTHER']+=1; odd.append((k,'gap cycles',gap))
print('residual',dict(cl),odd[:14])
