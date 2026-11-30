#include <iostream>
using namespace std;

int main() {
    int num = 4, fatorial = 1;
    for (int i = 1; i <= num; i++)
        fatorial *= i;
    cout << fatorial << endl;
    return 0;
}
