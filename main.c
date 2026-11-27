#include <stdio.h>

int main() {
    char name[50];
    int rollNo, marks[5];
    int total = 0, i;
    float percentage;
    int pass = 1;

    printf("STUDENT ACADEMIC PERFORMANCE SYSTEM\n");

    printf("\nEnter Student Name: ");
    scanf(" %[^\n]", name);

    printf("Enter Roll Number: ");
    scanf("%d", &rollNo);

    for(i = 0; i < 5; i++) {
        printf("Enter Subject %d Marks: ", i + 1);
        scanf("%d", &marks[i]);

        if(marks[i] < 0 || marks[i] > 100) {
            printf("Invalid marks!\n");
            return 1;
        }

        total += marks[i];

        if(marks[i] < 35) {
            pass = 0;
        }
    }

    percentage = total / 5.0;

    printf("\n------ STUDENT RESULT ------\n");
    printf("Name: %s\n", name);
    printf("Roll Number: %d\n", rollNo);
    printf("Total Marks: %d/500\n", total);
    printf("Percentage: %.2f%%\n", percentage);

    if(pass)
        printf("Result: PASS\n");
    else
        printf("Result: FAIL\n");

    if(pass && percentage >= 60)
        printf("Eligibility: ELIGIBLE\n");
    else
        printf("Eligibility: NOT ELIGIBLE\n");

    return 0;
}