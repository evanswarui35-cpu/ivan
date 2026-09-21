#include <stdio.h>

int main () {
	char name [30];
	float marks;
	
	printf("Enter Student Name: ");
	scanf("%s", name);
	
	printf("Enter Marks: ");
	scanf("%f", &marks);
	
	printf("\n--- Student Results ---\n");
	printf("Name %s\n", name);
	printf("Marks %.2f\n", marks);
	
	if (marks >=70) {
		printf("Grade: A\n");
	}
	else if (marks >=60) {
		printf("Grade: B\n");
	}
	else if (marks >=50){
		printf("Grade: C\n");
	}
	else if (marks >=40){
		printf("Grade: D\n");
	}
	else printf("Grade: F");
	
	return 0;
	
	
}